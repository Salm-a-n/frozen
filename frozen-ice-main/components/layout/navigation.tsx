"use client";

import Logo from "./logo";
import Link from "next/link";
import { usePathname } from "next/navigation";
import {
    motion,
    useScroll,
    useMotionValueEvent,
    AnimatePresence,
    useMotionValue,
    useTransform,
    useSpring,
    MotionValue,
} from "motion/react";
import { useState, useEffect, useRef, useCallback } from "react";
import { useStyle } from "@/context/style-context";

// ===============================
// CONSTANTS & CONFIG
// ===============================
const NAV_THEMES: Record<string, string> = {
    default: "var(--dark-raspberry)",
    "cheese-cake": "#3A2313",
    "ice-cream": "#F19803",
    "veg-salad": "#0F3408",
};

const NAV_LINKS = [
    { name: "Menu", href: "/#menu" },
    { name: "Franchise", href: "/franchise" },
    { name: "Gallery", href: "/gallery" },
    { name: "About Us", href: "/about-us" },
    { name: "Rewards", href: "/rewards" },
    { name: "Contact Us", href: "/contact-us" },
];

// ===============================
// EXTREME LIQUID WAVE NAV ITEM
// ===============================
interface FluidNavItemProps {
    link: { name: string; href: string };
    active: boolean;
    mouseX: MotionValue<number>;
    onClick?: () => void;
}

const FluidNavItem = ({ link, active, mouseX, onClick }: FluidNavItemProps) => {
    const ref = useRef<HTMLAnchorElement>(null);
    const [isHovered, setIsHovered] = useState(false);

    // Magnetic macOS Dock physics (Kept scale, removed Y-axis movement)
    const distance = useTransform(mouseX, (val) => {
        const bounds = ref.current?.getBoundingClientRect() ?? { x: 0, width: 0 };
        return val - bounds.x - bounds.width / 2;
    });

    const scaleTransform = useTransform(distance, [-150, 0, 150], [1, 1.3, 1]);
    const scale = useSpring(scaleTransform, { stiffness: 200, damping: 15, mass: 0.1 });

    // The core gradient used for the liquid drops
    const liquidGradient = "linear-gradient(135deg, color-mix(in srgb, var(--nav-theme) 100%, white 0%), color-mix(in srgb, var(--nav-theme) 60%, white 40%))";

    return (
        <motion.div 
            style={{ scale }} 
            className="relative flex items-center justify-center z-10"
            onMouseEnter={() => setIsHovered(true)}
            onMouseLeave={() => setIsHovered(false)}
        >
            <Link
                ref={ref}
                href={link.href}
                onClick={onClick}
                className={`
                    group relative flex items-center justify-center
                    px-5 py-2.5 min-w-[100px]
                    text-[14px] xl:text-[15px]
                    font-bold uppercase tracking-widest
                    whitespace-nowrap transition-colors duration-300
                    ${active ? "text-white" : "text-[#1ed5d2] hover:text-white"}
                `}
            >
                {/* ACTIVE STATE: Snapping Liquid Pill */}
                {active && (
                    <motion.span
                        layoutId="activeLiquidPill"
                        className="absolute inset-0 -z-10 shadow-[0_10px_30px_rgba(0,0,0,0.2)]"
                        style={{ background: liquidGradient, borderRadius: "24px" }}
                        transition={{ type: "spring", stiffness: 300, damping: 24 }}
                    />
                )}

                {/* HOVER STATE: The Wild Morphing Wave Blob */}
                {!active && isHovered && (
                    <motion.span
                        className="absolute inset-0 -z-10 shadow-[0_0_20px_var(--nav-theme)] opacity-80"
                        style={{ background: liquidGradient }}
                        initial={{ opacity: 0, scale: 0.5, borderRadius: "50%" }}
                        animate={{
                            opacity: 1,
                            scale: 1,
                            // This creates the literal liquid morphing/wave effect
                            borderRadius: [
                                "30% 70% 70% 30% / 30% 30% 70% 70%",
                                "50% 50% 30% 70% / 50% 60% 40% 60%",
                                "70% 30% 50% 50% / 60% 40% 60% 40%",
                                "30% 70% 70% 30% / 30% 30% 70% 70%"
                            ]
                        }}
                        transition={{
                            opacity: { duration: 0.2 },
                            scale: { type: "spring", stiffness: 300, damping: 20 },
                            borderRadius: { repeat: Infinity, duration: 3, ease: "linear" }
                        }}
                    />
                )}

                {/* Text */}
                <span className="relative z-20 drop-shadow-md">{link.name}</span>
            </Link>
        </motion.div>
    );
};

// ===============================
// MAIN NAVIGATION
// ===============================
export default function Navigation() {
    const { styles } = useStyle();
    const pathname = usePathname();
    const { scrollY } = useScroll();

    const [hidden, setHidden] = useState(false);
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
    const [currentHash, setCurrentHash] = useState("");

    const mouseX = useMotionValue(Infinity);

    const isHomePage = pathname === "/";
    const activeSlug = isHomePage ? styles.activeSlug : pathname?.split("/").filter(Boolean).pop();
    const themeColor = NAV_THEMES[activeSlug as keyof typeof NAV_THEMES] || NAV_THEMES.default;

    useEffect(() => {
        if (typeof window !== "undefined") {
            setCurrentHash(window.location.hash);
            const onHashChange = () => setCurrentHash(window.location.hash);
            window.addEventListener("hashchange", onHashChange);
            return () => window.removeEventListener("hashchange", onHashChange);
        }
    }, []);

    useMotionValueEvent(scrollY, "change", (latest) => {
        const previous = scrollY.getPrevious() ?? 0;
        if (latest > previous && latest > 140) {
            setHidden(true);
        } else if (latest < previous) {
            setHidden(false);
        }
    });

    const isActive = useCallback((href: string) => {
        if (href.includes("#")) {
            const [path, hash] = href.split("#");
            return pathname === path && currentHash === `#${hash}`;
        }
        return pathname === href;
    }, [pathname, currentHash]);

    const toggleMobileMenu = useCallback(() => setMobileMenuOpen((prev) => !prev), []);
    const closeMobileMenu = useCallback(() => setMobileMenuOpen(false), []);

    return (
        <>
            {/* DESKTOP NAV - Fully Transparent Glass Base */}
            <motion.nav
                variants={{
                    visible: { y: 0, opacity: 1 },
                    hidden: { y: -120, opacity: 0 },
                }}
                animate={hidden ? "hidden" : "visible"}
                transition={{ duration: 0.45, ease: [0.22, 1, 0.36, 1] }}
                onMouseMove={(e) => mouseX.set(e.pageX)}
                onMouseLeave={() => mouseX.set(Infinity)}
                className="
                    fixed hidden md:flex top-5 left-1/2 -translate-x-1/2 z-50
                    w-[95%] max-w-[1320px] h-[85px] px-6 lg:px-10
                    items-center rounded-full overflow-visible isolate
                    bg-transparent backdrop-blur-[12px] border border-white/20 shadow-lg
                "
                style={{ "--nav-theme": themeColor } as React.CSSProperties}
            >
                <div className="relative z-10 flex items-center justify-between w-full h-full">
                    {/* LEFT LINKS */}
                    <div className="flex items-center gap-2 xl:gap-4 flex-1 h-full">
                        {NAV_LINKS.slice(0, 3).map((link) => (
                            <FluidNavItem key={link.name} link={link} active={isActive(link.href)} mouseX={mouseX} />
                        ))}
                    </div>

                    {/* CENTER LOGO */}
                    <motion.div
                        initial={{ opacity: 0, scale: 0.8 }}
                        animate={{ opacity: 1, scale: 1 }}
                        transition={{ type: "spring", damping: 20 }}
                        className="relative z-30 flex items-center justify-center w-[180px] xl:w-[220px]"
                    >
                        <Link href="/" className="block transition-transform duration-300 hover:scale-110">
                            <Logo />
                        </Link>
                    </motion.div>

                    {/* RIGHT LINKS */}
                    <div className="flex items-center justify-end gap-2 xl:gap-4 flex-1 h-full">
                        {NAV_LINKS.slice(3).map((link) => (
                            <FluidNavItem key={link.name} link={link} active={isActive(link.href)} mouseX={mouseX} />
                        ))}
                    </div>
                </div>
            </motion.nav>

            {/* MOBILE FLOATING HEADER */}
            <motion.div
                variants={{ visible: { y: 0, opacity: 1 }, hidden: { y: -120, opacity: 0 } }}
                animate={hidden ? "hidden" : "visible"}
                transition={{ duration: 0.4 }}
                className="fixed top-4 left-4 right-4 z-50 md:hidden"
            >
                <div className="relative h-[64px] rounded-full overflow-hidden border border-white/20 bg-white/[0.08] backdrop-blur-xl shadow-lg flex items-center justify-between px-4">
                    <Link href="/" className="relative z-10 w-[95px]">
                        <Logo />
                    </Link>

                    <motion.button
                        whileTap={{ scale: 0.9 }}
                        onClick={toggleMobileMenu}
                        className="relative z-10 w-11 h-11 rounded-full bg-white/[0.1] border border-white/20 backdrop-blur-md flex flex-col items-center justify-center gap-1.5"
                    >
                        <motion.span animate={mobileMenuOpen ? { rotate: 45, y: 8 } : { rotate: 0, y: 0 }} className="w-6 h-[2px] rounded-full bg-[#3B2516]" />
                        <motion.span animate={mobileMenuOpen ? { opacity: 0 } : { opacity: 1 }} className="w-6 h-[2px] rounded-full bg-[#3B2516]" />
                        <motion.span animate={mobileMenuOpen ? { rotate: -45, y: -8 } : { rotate: 0, y: 0 }} className="w-6 h-[2px] rounded-full bg-[#3B2516]" />
                    </motion.button>
                </div>
            </motion.div>

            {/* MOBILE DRAWER */}
            <AnimatePresence>
                {mobileMenuOpen && (
                    <>
                        <motion.div
                            initial={{ opacity: 0 }}
                            animate={{ opacity: 1 }}
                            exit={{ opacity: 0 }}
                            className="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 md:hidden"
                            onClick={closeMobileMenu}
                        />

                        <motion.div
                            initial={{ x: "-100%" }}
                            animate={{ x: 0 }}
                            exit={{ x: "-100%" }}
                            transition={{ type: "spring", stiffness: 250, damping: 30 }}
                            className="fixed top-0 left-0 bottom-0 z-50 md:hidden w-[80%] max-w-[320px] bg-white/10 backdrop-blur-3xl border-r border-white/20 shadow-2xl"
                            style={{ "--nav-theme": themeColor } as React.CSSProperties}
                        >
                            <div className="relative z-10 p-8 h-full flex flex-col">
                                <div className="mb-12 w-[140px]">
                                    <Logo />
                                </div>

                                <div className="flex flex-col gap-4">
                                    {NAV_LINKS.map((link, index) => {
                                        const active = isActive(link.href);
                                        return (
                                            <motion.div key={link.name} initial={{ opacity: 0, x: -30 }} animate={{ opacity: 1, x: 0 }} transition={{ delay: index * 0.08 }}>
                                                <Link
                                                    href={link.href}
                                                    onClick={closeMobileMenu}
                                                    className={`
                                                        relative block overflow-hidden rounded-2xl px-6 py-4
                                                        text-[16px] uppercase tracking-widest font-bold
                                                        transition-all duration-300 border border-white/20
                                                        ${active ? "text-white" : "text-[#d7d0cb] bg-white/5 hover:text-white"}
                                                    `}
                                                >
                                                    {active && (
                                                        <motion.span
                                                            layoutId="mobileActive"
                                                            className="absolute inset-0 -z-10"
                                                            style={{ background: "linear-gradient(135deg, var(--nav-theme), rgba(255,255,255,0.4))" }}
                                                        />
                                                    )}
                                                    <span className="relative z-10">{link.name}</span>
                                                </Link>
                                            </motion.div>
                                        );
                                    })}
                                </div>
                            </div>
                        </motion.div>
                    </>
                )}
            </AnimatePresence>
        </>
    );
}