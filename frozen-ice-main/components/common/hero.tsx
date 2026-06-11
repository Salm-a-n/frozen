// "use client";

// import { ReactNode, FC } from "react";
// import Image from "next/image";
// import { motion } from "motion/react";
// import { ImageType } from "@/types/common";

// interface HeroProps {
//     backgroundImage: ImageType;
//     title: string;
//     description: string;
//     overlayColor?: string;
//     children?: ReactNode;
// }

// export default function Hero({ backgroundImage, title, description, overlayColor, children }: HeroProps) {
//     return (
//         <div className="relative w-full h-[80vh] flex items-center px-8 lg:px-24 overflow-hidden">
//             <div className="absolute inset-0 z-1 opacity-50" style={{ background: overlayColor }} />

//             <div className="absolute inset-0 z-0">
//                 <Image
//                     src={backgroundImage.src}
//                     alt={backgroundImage.alt}
//                     fill
//                     className="object-cover"
//                     priority
//                     unoptimized  // ← ADD THIS LINE
//                 />
//                 <div className="absolute inset-0 bg-black/45" />
//             </div>

//             <div className="relative z-10 w-full max-w-full lg:max-w-2xl ">
//                 <motion.h1
//                     initial={{ y: 30, opacity: 0 }}
//                     animate={{ y: 0, opacity: 1 }}
//                     transition={{ duration: 0.8, ease: "easeOut" }}
//                     className="text-white text-2xl lg:text-4xl font-bold leading-loose"
//                 >
//                     {title}
//                 </motion.h1>
//                 <motion.p
//                     initial={{ y: 30, opacity: 0 }}
//                     animate={{ y: 0, opacity: 1 }}
//                     transition={{ duration: 0.8, delay: 0.2, ease: "easeOut" }}
//                     className="text-[22px] text-white/90 leading-relaxed mt-4"
//                 >
//                     {description}
//                 </motion.p>
//                 {children && (
//                     <div className="py-4">
//                         {children}
//                     </div>
//                 )}
//             </div>
//         </div>
//     );
// }
"use client";

import { ReactNode, FC } from "react";
import Image from "next/image";
import { motion } from "motion/react";
import { ImageType } from "@/types/common";

interface HeroProps {
    backgroundImage: ImageType;
    title: string;
    description: string;
    overlayColor?: string;
    children?: ReactNode;
    showBlackOverlay?: boolean;
    // NEW: Allow passing custom text colors
    titleClassName?: string;
    descriptionClassName?: string;
}

export default function Hero({ 
    backgroundImage, 
    title, 
    description, 
    overlayColor, 
    children,
    showBlackOverlay = true,
    // NEW: Default to white if no custom class is provided
    titleClassName = "text-white",
    descriptionClassName = "text-white/90"
}: HeroProps) {
    return (
        <div className="relative w-full h-screen flex items-center px-8 lg:px-24 overflow-hidden">
            {/* Color overlay (if provided) */}
            {overlayColor && (
                <div className="absolute inset-0 z-1 opacity-50" style={{ background: overlayColor }} />
            )}

            {/* Background Image Container */}
            <div className="absolute inset-0 z-0">
                <Image
                    src={backgroundImage.src}
                    alt={backgroundImage.alt}
                    fill
                    className="object-cover"
                    priority
                    unoptimized
                />
                
                {/* Black overlay - conditionally rendered */}
                {showBlackOverlay && (
                    <div className="absolute inset-0 bg-black/45" />
                )}
            </div>

            {/* Content */}
            <div className="relative z-10 w-full max-w-full lg:max-w-2xl">
                <motion.h1
                    initial={{ y: 30, opacity: 0 }}
                    animate={{ y: 0, opacity: 1 }}
                    transition={{ duration: 0.8, ease: "easeOut" }}
                    // CHANGED: Use the dynamic prop for color
                    className={`${titleClassName} text-2xl lg:text-4xl font-bold leading-loose`}
                >
                    {title}
                </motion.h1>
                
                <motion.p
                    initial={{ y: 30, opacity: 0 }}
                    animate={{ y: 0, opacity: 1 }}
                    transition={{ duration: 0.8, delay: 0.2, ease: "easeOut" }}
                    // CHANGED: Use the dynamic prop for color
                    className={`${descriptionClassName} text-[22px] leading-relaxed mt-4`}
                >
                    {description}
                </motion.p>
                
                {children && (
                    <div className="py-4">
                        {children}
                    </div>
                )}
            </div>
        </div>
    );
}