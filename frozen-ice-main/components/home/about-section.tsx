"use client";

import { ButtonType, ImageType } from '@/types/common';
import { motion } from 'motion/react';
import Image from 'next/image';
import Button from '../ui/button';

interface AboutSectionProps {
    title: string;
    heading: string;
    description: string;
    body: string;
    button: ButtonType;
    image: ImageType;
    bg_image: string;
    bg_gradient: string;
}

const AboutSection = ({ data, dynamicImage }: { data: AboutSectionProps, dynamicImage?: string }) => {
    return (
        <div className="relative min-h-[100dvh] lg:min-h-0 lg:h-full py-6 lg:py-0 w-full flex items-center overflow-hidden">
            <div className="absolute inset-0 z-0">
                <Image
                    src={data.bg_image}
                    alt={data.title}
                    fill
                    className="object-cover blur-sm"
                    priority
                />
                <div
                    className="absolute inset-0 opacity-60"
                    style={{ background: `var(--theme-gradient)` }}
                />
            </div>
            <div
                className="relative z-10 flex flex-col justify-center items-center gap-y-4 lg:gap-x-16 lg:gap-y-8 xl:gap-28 lg:flex-row lg:justify-between max-lg:max-w-2xl mx-auto max-w-full px-5 lg:px-24"
            >
                <div className="w-full lg:w-1/2 overflow-hidden rounded-xl max-w-[400px] sm:max-w-[280px] lg:max-w-[450px] max-h-[450px]">
                    <motion.div
                        key={dynamicImage || data.image.src}
                        initial={{ opacity: 0, x: -20 }}
                        animate={{ opacity: 1, x: 0 }}
                        whileHover={{ scale: 1.1 }}
                        transition={{ duration: 0.6 }}
                        className="w-full h-full"
                    >
                        <Image
                            width={data.image.width}
                            height={data.image.height}
                            src={dynamicImage || data.image.src}
                            alt={data.image.alt}
                            className="w-full h-auto rounded-xl object-cover shadow-2xl"
                        />
                    </motion.div>
                </div>
                
                <div className="w-full lg:w-1/2 flex flex-col items-center text-center lg:items-start lg:text-left">
                    <div className="lg:max-w-xl flex flex-col items-center lg:items-start">
                        <motion.h2
                            initial={{ opacity: 0, y: 20 }}
                            whileInView={{ opacity: 1, y: 0 }}
                            viewport={{ once: true }}
                            transition={{ duration: 0.8 }}
                            className="font-playfair font-bold text-[22px] sm:text-[28px] md:font-pacifico md:font-normal md:text-[48px] mt-2 mb-1 lg:my-4"
                        >
                            {data.title}
                        </motion.h2>
                        
                        <motion.h3
                            initial={{ opacity: 0, y: 20 }}
                            whileInView={{ opacity: 1, y: 0 }}
                            viewport={{ once: true }}
                            transition={{ duration: 0.8 }}
                            className="font-montserrat font-semibold text-[14px] md:text-[32px] mb-2 lg:pb-3"
                        >
                            {data.heading}
                        </motion.h3>
                        
                        <motion.p
                            initial={{ opacity: 0, y: 20 }}
                            whileInView={{ opacity: 1, y: 0 }}
                            viewport={{ once: true }}
                            transition={{ duration: 0.8, delay: 0.1 }}
                            className="text-[13px] sm:text-base lg:text-lg text-zinc-900 mb-3 lg:mb-8 leading-snug lg:leading-relaxed"
                        >
                            {data.description}
                        </motion.p>
                        
                        <motion.p
                            initial={{ opacity: 0, y: 20 }}
                            whileInView={{ opacity: 1, y: 0 }}
                            viewport={{ once: true }}
                            transition={{ duration: 0.8, delay: 0.2 }}
                            className="text-[13px] sm:text-base lg:text-lg text-zinc-900 mb-4 lg:mb-8 leading-snug lg:leading-relaxed"
                        >
                            {data.body}
                        </motion.p>
                        
                        <motion.div
                            initial={{ opacity: 0, y: 20 }}
                            whileInView={{ opacity: 1, y: 0 }}
                            viewport={{ once: true }}
                            transition={{ duration: 0.8, delay: 0.4 }}
                            whileHover={{ scale: 1.05 }}
                            whileTap={{ scale: 0.95 }}
                            className="transition-colors uppercase tracking-widest w-[90%] sm:w-[250px] lg:w-1/2"
                        >
                            <Button fullWidth variant="primary" size="sm" href={data.button.link}>
                                {data.button.label}
                            </Button>
                        </motion.div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default AboutSection;