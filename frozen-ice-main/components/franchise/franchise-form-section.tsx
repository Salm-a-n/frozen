"use client";

import Image from "next/image";
import { motion, AnimatePresence } from "motion/react";
import { useState } from "react";
import Button from "../ui/button";
import { ImageType } from "@/types/common";
import emailjs from "@emailjs/browser";

interface FranchiseFormSectionProps {
    backgroundImage: ImageType;
    title: string;
    description: string;
    successTitle: string;
    successMessage: string;
    buttonText: string;
    sections: {
        personal: {
            title: string;
            fields: {
                full_name: string;
                phone: string;
                email: string;
                city: string;
                country: string;
            };
        };
        investment: {
            title: string;
            fields: {
                has_capital: { label: string; options: string[] };
                budget: { label: string; options: string[] };
                ownership_type: { label: string; options: string[] };
            };
        };
        location: {
            title: string;
            fields: {
                preferred_location: string;
                has_location: { label: string; options: string[] };
                location_description: string;
                store_size: { label: string; options: string[] };
            };
        };
        background: {
            title: string;
            fields: {
                has_experience: { label: string; options: string[] };
                experience_description: string;
                owned_business: { label: string; options: string[] };
            };
        };
        goals: {
            title: string;
            fields: {
                reason: string;
                timeline: { label: string; options: string[] };
            };
        };
        additional: {
            title: string;
            fields: {
                linkedin: string;
                comments: string;
            };
        };
    };
}

type FormStatus = "idle" | "loading" | "success" | "error";

type FranchiseFormData = {
    full_name: string;
    phone: string;
    email: string;
    city: string;
    country: string;
    has_capital: string;
    budget: string;
    ownership_type: string;
    preferred_location: string;
    has_location: string;
    location_description: string;
    store_size: string;
    has_experience: string;
    experience_description: string;
    owned_business: string;
    reason: string;
    timeline: string;
    linkedin: string;
    comments: string;
};

const defaultFormData: FranchiseFormData = {
    full_name: "",
    phone: "",
    email: "",
    city: "",
    country: "",
    has_capital: "",
    budget: "",
    ownership_type: "",
    preferred_location: "",
    has_location: "",
    location_description: "",
    store_size: "",
    has_experience: "",
    experience_description: "",
    owned_business: "",
    reason: "",
    timeline: "",
    linkedin: "",
    comments: "",
};

const TOTAL_STEPS = 6;

export default function FranchiseFormSection({
    backgroundImage,
    title,
    description,
    successTitle,
    successMessage,
    buttonText,
    sections,
}: FranchiseFormSectionProps) {
    const [currentStep, setCurrentStep] = useState(1);
    const [formData, setFormData] = useState<FranchiseFormData>(defaultFormData);
    const [status, setStatus] = useState<FormStatus>("idle");
    const [feedback, setFeedback] = useState<string>("");

    const handleChange = (
        e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>
    ) => {
        setFormData((prev) => ({ ...prev, [e.target.name]: e.target.value }));
    };

    const handleRadioChange = (name: string, value: string) => {
        setFormData((prev) => ({ ...prev, [name]: value }));
    };

    const handleNext = () => {
        // Validate per step before advancing
        if (currentStep === 1) {
            if (!formData.full_name || !formData.phone || !formData.email || !formData.city || !formData.country) {
                setFeedback("Please fill in all required fields.");
                setStatus("error");
                return;
            }
        }
        if (currentStep === 2) {
            if (!formData.has_capital || !formData.budget || !formData.ownership_type) {
                setFeedback("Please fill in all required fields.");
                setStatus("error");
                return;
            }
        }
        if (currentStep === 3) {
            if (!formData.preferred_location || !formData.has_location || !formData.store_size) {
                setFeedback("Please fill in all required fields.");
                setStatus("error");
                return;
            }
        }
        if (currentStep === 4) {
            if (!formData.has_experience || !formData.owned_business) {
                setFeedback("Please fill in all required fields.");
                setStatus("error");
                return;
            }
        }
        if (currentStep === 5) {
            if (!formData.reason || !formData.timeline) {
                setFeedback("Please fill in all required fields.");
                setStatus("error");
                return;
            }
        }

        setFeedback("");
        setStatus("idle");

        if (currentStep < TOTAL_STEPS) {
            setCurrentStep((prev) => prev + 1);
        }
    };

    const handlePrev = () => {
        setFeedback("");
        setStatus("idle");
        if (currentStep > 1) {
            setCurrentStep((prev) => prev - 1);
        }
    };

    // ✅ NEW: Submit to Laravel API
    const submitToLaravel = async (data: FranchiseFormData) => {
        try {
            const response = await fetch('http://127.0.0.1:8000/api/submit-franchise', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    full_name: data.full_name,
                    phone: data.phone,
                    email: data.email,
                    city: data.city,
                    country: data.country,
                    has_capital: data.has_capital,
                    budget: data.budget,
                    ownership_type: data.ownership_type,
                    preferred_location: data.preferred_location,
                    has_location: data.has_location,
                    location_description: data.location_description || "",
                    store_size: data.store_size,
                    has_experience: data.has_experience,
                    experience_description: data.experience_description || "",
                    owned_business: data.owned_business,
                    reason: data.reason,
                    timeline: data.timeline,
                    linkedin: data.linkedin || "",
                    comments: data.comments || "",
                }),
            });

            const result = await response.json();
            
            if (result.status === true || response.status === 201) {
                console.log('✅ Laravel: Application saved successfully');
                return true;
            } else {
                console.error('❌ Laravel Error:', result);
                return false;
            }
        } catch (error) {
            console.error('❌ Laravel API Error:', error);
            return false;
        }
    };

    // ✅ UPDATED: Submit to both EmailJS AND Laravel
    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();

        if (currentStep !== TOTAL_STEPS) return;

        setStatus("loading");
        setFeedback("");

        // First, submit to Laravel API
        const laravelSuccess = await submitToLaravel(formData);
        
        if (!laravelSuccess) {
            setStatus("error");
            setFeedback("Failed to submit application. Please try again.");
            return;
        }

        // Then, send to EmailJS
        const templateParams = {
            full_name: formData.full_name,
            email: formData.email,
            phone: formData.phone,
            city: formData.city,
            country: formData.country,
            has_capital: formData.has_capital,
            budget: formData.budget,
            ownership_type: formData.ownership_type,
            preferred_location: formData.preferred_location,
            has_location: formData.has_location,
            location_description: formData.location_description || "N/A",
            store_size: formData.store_size,
            has_experience: formData.has_experience,
            experience_description: formData.experience_description || "N/A",
            owned_business: formData.owned_business,
            reason: formData.reason,
            timeline: formData.timeline,
            linkedin: formData.linkedin || "N/A",
            comments: formData.comments || "N/A",
            date: new Date().toLocaleDateString("en-US", {
                year: "numeric",
                month: "long",
                day: "numeric",
            }),
        };

        try {
            const result = await emailjs.send(
                process.env.NEXT_PUBLIC_EMAILJS_SERVICE_ID!,
                process.env.NEXT_PUBLIC_EMAILJS_TEMPLATE_ID!,
                templateParams,
                process.env.NEXT_PUBLIC_EMAILJS_PUBLIC_KEY!
            );

            if (result.status === 200) {
                setStatus("success");
                setFormData(defaultFormData);
                setCurrentStep(1);
            } else {
                throw new Error("Unexpected response from EmailJS");
            }
        } catch (error) {
            console.error("EmailJS Error:", error);
            // Note: Laravel already saved the data, so this is just an email failure
            setFeedback("Application saved but email notification failed. We'll contact you soon.");
            setStatus("error");
        }
    };

    const handleReset = () => {
        setStatus("idle");
        setFormData(defaultFormData);
        setFeedback("");
        setCurrentStep(1);
    };

    const inputClasses =
        "w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-white/60 focus:outline-none focus:border-white/50 focus:bg-white/20 transition-all";
    const selectClasses =
        "w-full px-4 py-3 bg-[#1e1e1e] border border-white/20 rounded-lg text-white focus:outline-none focus:border-white/50 transition-all";

    const isLoading = status === "loading";
    const progressPercentage = (currentStep / TOTAL_STEPS) * 100;

    return (
        <div className="relative w-full min-h-screen flex items-center px-8 lg:px-24 py-20 overflow-hidden">
            <div className="absolute inset-0 z-0">
                <Image
                    src={backgroundImage.src}
                    alt={backgroundImage.alt}
                    fill
                    className="object-cover"
                    priority
                />
                <div className="absolute inset-0 bg-black/70" />
            </div>

            <div className="relative z-10 w-full max-w-4xl mx-auto">
                <div className="text-center mb-12">
                    <motion.div
                        initial={{ y: 30, opacity: 0 }}
                        animate={{ y: 0, opacity: 1 }}
                        transition={{ duration: 0.8, ease: "easeOut" }}
                    >
                        <h2 className="text-4xl lg:text-5xl font-bold text-white font-primary leading-tight playfair-display mb-4">
                            {title}
                        </h2>
                    </motion.div>
                    <motion.div
                        initial={{ y: 30, opacity: 0 }}
                        animate={{ y: 0, opacity: 1 }}
                        transition={{ duration: 0.8, delay: 0.2, ease: "easeOut" }}
                    >
                        <p className="text-lg text-white/80 leading-relaxed max-w-2xl mx-auto">{description}</p>
                    </motion.div>
                </div>

                <AnimatePresence mode="wait">
                    {status === "success" ? (
                        <motion.div
                            key="success"
                            initial={{ scale: 0.8, opacity: 0, y: 20 }}
                            animate={{ scale: 1, opacity: 1, y: 0 }}
                            exit={{ scale: 0.8, opacity: 0, y: -20 }}
                            transition={{ duration: 0.5, type: "spring", stiffness: 200, damping: 20 }}
                            className="bg-white/10 backdrop-blur-sm rounded-2xl p-12 border border-white/20 text-center"
                        >
                            <div className="w-24 h-24 mx-auto mb-6 rounded-full bg-green-500/20 flex items-center justify-center">
                                <svg className="w-12 h-12 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <h3 className="text-3xl font-bold text-white mb-3">{successTitle}</h3>
                            <p className="text-white/80 mb-8 text-lg">{successMessage}</p>
                            <Button variant="primary" onClick={handleReset}>
                                Submit Another Application
                            </Button>
                        </motion.div>
                    ) : (
                        <motion.form
                            key="form"
                            initial={{ y: 30, opacity: 0 }}
                            animate={{ y: 0, opacity: 1 }}
                            exit={{ y: -30, opacity: 0 }}
                            transition={{ duration: 0.3 }}
                            onSubmit={currentStep === TOTAL_STEPS ? handleSubmit : (e) => { e.preventDefault(); handleNext(); }}
                            className="bg-white/10 backdrop-blur-sm rounded-2xl p-8 lg:p-10 border border-white/20 relative"
                        >
                            {/* Progress Bar */}
                            <div className="absolute top-0 left-0 w-full h-1.5 bg-white/10 rounded-t-2xl overflow-hidden">
                                <motion.div
                                    className="h-full bg-[#c24b89]"
                                    initial={{ width: 0 }}
                                    animate={{ width: `${progressPercentage}%` }}
                                    transition={{ duration: 0.3, ease: "easeInOut" }}
                                />
                            </div>

                            <div className="mb-6 flex justify-between tracking-wider text-sm text-white/60 uppercase font-medium mt-2">
                                <span>Step {currentStep} of {TOTAL_STEPS}</span>
                            </div>

                            <AnimatePresence mode="wait">
                                {/* Section 1 */}
                                {currentStep === 1 && (
                                    <motion.div
                                        key="step1"
                                        initial={{ opacity: 0, x: 20 }}
                                        animate={{ opacity: 1, x: 0 }}
                                        exit={{ opacity: 0, x: -20 }}
                                        transition={{ duration: 0.3 }}
                                        className="mb-10"
                                    >
                                        <h3 className="text-2xl font-semibold text-white mb-6 border-b border-white/20 pb-2">{sections.personal.title}</h3>
                                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                            <div>
                                                <label className="block text-white/80 mb-2 text-sm font-medium">{sections.personal.fields.full_name} *</label>
                                                <input type="text" name="full_name" value={formData.full_name} onChange={handleChange} className={inputClasses} disabled={isLoading} />
                                            </div>
                                            <div>
                                                <label className="block text-white/80 mb-2 text-sm font-medium">{sections.personal.fields.phone} *</label>
                                                <input type="tel" name="phone" value={formData.phone} onChange={handleChange} className={inputClasses} disabled={isLoading} />
                                            </div>
                                            <div className="md:col-span-2">
                                                <label className="block text-white/80 mb-2 text-sm font-medium">{sections.personal.fields.email} *</label>
                                                <input type="email" name="email" value={formData.email} onChange={handleChange} className={inputClasses} disabled={isLoading} />
                                            </div>
                                            <div>
                                                <label className="block text-white/80 mb-2 text-sm font-medium">{sections.personal.fields.city} *</label>
                                                <input type="text" name="city" value={formData.city} onChange={handleChange} className={inputClasses} disabled={isLoading} />
                                            </div>
                                            <div>
                                                <label className="block text-white/80 mb-2 text-sm font-medium">{sections.personal.fields.country} *</label>
                                                <input type="text" name="country" value={formData.country} onChange={handleChange} className={inputClasses} disabled={isLoading} />
                                            </div>
                                        </div>
                                    </motion.div>
                                )}

                                {/* Section 2 */}
                                {currentStep === 2 && (
                                    <motion.div
                                        key="step2"
                                        initial={{ opacity: 0, x: 20 }}
                                        animate={{ opacity: 1, x: 0 }}
                                        exit={{ opacity: 0, x: -20 }}
                                        transition={{ duration: 0.3 }}
                                        className="mb-10"
                                    >
                                        <h3 className="text-2xl font-semibold text-white mb-6 border-b border-white/20 pb-2">{sections.investment.title}</h3>
                                        <div className="space-y-6">
                                            <div>
                                                <label className="block text-white/80 mb-3 text-sm font-medium">{sections.investment.fields.has_capital.label} *</label>
                                                <div className="flex gap-6">
                                                    {sections.investment.fields.has_capital.options.map((opt) => (
                                                        <label key={opt} className="flex items-center gap-2 cursor-pointer text-white">
                                                            <input type="radio" name="has_capital" value={opt} checked={formData.has_capital === opt} onChange={(e) => handleRadioChange("has_capital", e.target.value)} disabled={isLoading} className="w-5 h-5 accent-[#c24b89]" />
                                                            {opt}
                                                        </label>
                                                    ))}
                                                </div>
                                            </div>
                                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                                <div>
                                                    <label className="block text-white/80 mb-2 text-sm font-medium">{sections.investment.fields.budget.label} *</label>
                                                    <select name="budget" value={formData.budget} onChange={handleChange} className={selectClasses} disabled={isLoading}>
                                                        <option value="" disabled>Select an option</option>
                                                        {sections.investment.fields.budget.options.map((opt) => (
                                                            <option key={opt} value={opt}>{opt}</option>
                                                        ))}
                                                    </select>
                                                </div>
                                                <div>
                                                    <label className="block text-white/80 mb-2 text-sm font-medium">{sections.investment.fields.ownership_type.label} *</label>
                                                    <select name="ownership_type" value={formData.ownership_type} onChange={handleChange} className={selectClasses} disabled={isLoading}>
                                                        <option value="" disabled>Select an option</option>
                                                        {sections.investment.fields.ownership_type.options.map((opt) => (
                                                            <option key={opt} value={opt}>{opt}</option>
                                                        ))}
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </motion.div>
                                )}

                                {/* Section 3 */}
                                {currentStep === 3 && (
                                    <motion.div
                                        key="step3"
                                        initial={{ opacity: 0, x: 20 }}
                                        animate={{ opacity: 1, x: 0 }}
                                        exit={{ opacity: 0, x: -20 }}
                                        transition={{ duration: 0.3 }}
                                        className="mb-10"
                                    >
                                        <h3 className="text-2xl font-semibold text-white mb-6 border-b border-white/20 pb-2">{sections.location.title}</h3>
                                        <div className="space-y-6">
                                            <div>
                                                <label className="block text-white/80 mb-2 text-sm font-medium">{sections.location.fields.preferred_location} *</label>
                                                <input type="text" name="preferred_location" value={formData.preferred_location} onChange={handleChange} className={inputClasses} disabled={isLoading} />
                                            </div>
                                            <div>
                                                <label className="block text-white/80 mb-3 text-sm font-medium">{sections.location.fields.has_location.label} *</label>
                                                <div className="flex gap-6">
                                                    {sections.location.fields.has_location.options.map((opt) => (
                                                        <label key={opt} className="flex items-center gap-2 cursor-pointer text-white">
                                                            <input type="radio" name="has_location" value={opt} checked={formData.has_location === opt} onChange={(e) => handleRadioChange("has_location", e.target.value)} disabled={isLoading} className="w-5 h-5 accent-[#c24b89]" />
                                                            {opt}
                                                        </label>
                                                    ))}
                                                </div>
                                            </div>

                                            <AnimatePresence>
                                                {formData.has_location === "Yes" && (
                                                    <motion.div
                                                        initial={{ height: 0, opacity: 0 }}
                                                        animate={{ height: "auto", opacity: 1 }}
                                                        exit={{ height: 0, opacity: 0 }}
                                                        className="overflow-hidden"
                                                    >
                                                        <label className="block text-white/80 mb-2 mt-2 text-sm font-medium">{sections.location.fields.location_description}</label>
                                                        <textarea name="location_description" value={formData.location_description} onChange={handleChange} rows={3} className={`${inputClasses} resize-none`} disabled={isLoading} />
                                                    </motion.div>
                                                )}
                                            </AnimatePresence>

                                            <div>
                                                <label className="block text-white/80 mb-2 text-sm font-medium">{sections.location.fields.store_size.label} *</label>
                                                <select name="store_size" value={formData.store_size} onChange={handleChange} className={selectClasses} disabled={isLoading}>
                                                    <option value="" disabled>Select an option</option>
                                                    {sections.location.fields.store_size.options.map((opt) => (
                                                        <option key={opt} value={opt}>{opt}</option>
                                                    ))}
                                                </select>
                                            </div>
                                        </div>
                                    </motion.div>
                                )}

                                {/* Section 4 */}
                                {currentStep === 4 && (
                                    <motion.div
                                        key="step4"
                                        initial={{ opacity: 0, x: 20 }}
                                        animate={{ opacity: 1, x: 0 }}
                                        exit={{ opacity: 0, x: -20 }}
                                        transition={{ duration: 0.3 }}
                                        className="mb-10"
                                    >
                                        <h3 className="text-2xl font-semibold text-white mb-6 border-b border-white/20 pb-2">{sections.background.title}</h3>
                                        <div className="space-y-6">
                                            <div>
                                                <label className="block text-white/80 mb-3 text-sm font-medium">{sections.background.fields.has_experience.label} *</label>
                                                <div className="flex gap-6">
                                                    {sections.background.fields.has_experience.options.map((opt) => (
                                                        <label key={opt} className="flex items-center gap-2 cursor-pointer text-white">
                                                            <input type="radio" name="has_experience" value={opt} checked={formData.has_experience === opt} onChange={(e) => handleRadioChange("has_experience", e.target.value)} disabled={isLoading} className="w-5 h-5 accent-[#c24b89]" />
                                                            {opt}
                                                        </label>
                                                    ))}
                                                </div>
                                            </div>

                                            <AnimatePresence>
                                                {formData.has_experience === "Yes" && (
                                                    <motion.div
                                                        initial={{ height: 0, opacity: 0 }}
                                                        animate={{ height: "auto", opacity: 1 }}
                                                        exit={{ height: 0, opacity: 0 }}
                                                        className="overflow-hidden"
                                                    >
                                                        <label className="block text-white/80 mb-2 mt-2 text-sm font-medium">{sections.background.fields.experience_description}</label>
                                                        <textarea name="experience_description" value={formData.experience_description} onChange={handleChange} rows={3} className={`${inputClasses} resize-none`} disabled={isLoading} />
                                                    </motion.div>
                                                )}
                                            </AnimatePresence>

                                            <div>
                                                <label className="block text-white/80 mb-3 text-sm font-medium">{sections.background.fields.owned_business.label} *</label>
                                                <div className="flex gap-6">
                                                    {sections.background.fields.owned_business.options.map((opt) => (
                                                        <label key={opt} className="flex items-center gap-2 cursor-pointer text-white">
                                                            <input type="radio" name="owned_business" value={opt} checked={formData.owned_business === opt} onChange={(e) => handleRadioChange("owned_business", e.target.value)} disabled={isLoading} className="w-5 h-5 accent-[#c24b89]" />
                                                            {opt}
                                                        </label>
                                                    ))}
                                                </div>
                                            </div>
                                        </div>
                                    </motion.div>
                                )}

                                {/* Section 5 */}
                                {currentStep === 5 && (
                                    <motion.div
                                        key="step5"
                                        initial={{ opacity: 0, x: 20 }}
                                        animate={{ opacity: 1, x: 0 }}
                                        exit={{ opacity: 0, x: -20 }}
                                        transition={{ duration: 0.3 }}
                                        className="mb-10"
                                    >
                                        <h3 className="text-2xl font-semibold text-white mb-6 border-b border-white/20 pb-2">{sections.goals.title}</h3>
                                        <div className="space-y-6">
                                            <div>
                                                <label className="block text-white/80 mb-2 text-sm font-medium">{sections.goals.fields.reason} *</label>
                                                <textarea name="reason" value={formData.reason} onChange={handleChange} rows={4} className={`${inputClasses} resize-none`} disabled={isLoading} />
                                            </div>
                                            <div>
                                                <label className="block text-white/80 mb-3 text-sm font-medium">{sections.goals.fields.timeline.label} *</label>
                                                <div className="flex flex-col sm:flex-row sm:gap-6 gap-3">
                                                    {sections.goals.fields.timeline.options.map((opt) => (
                                                        <label key={opt} className="flex items-center gap-2 cursor-pointer text-white">
                                                            <input type="radio" name="timeline" value={opt} checked={formData.timeline === opt} onChange={(e) => handleRadioChange("timeline", e.target.value)} disabled={isLoading} className="w-5 h-5 accent-[#c24b89]" />
                                                            {opt}
                                                        </label>
                                                    ))}
                                                </div>
                                            </div>
                                        </div>
                                    </motion.div>
                                )}

                                {/* Section 6 */}
                                {currentStep === 6 && (
                                    <motion.div
                                        key="step6"
                                        initial={{ opacity: 0, x: 20 }}
                                        animate={{ opacity: 1, x: 0 }}
                                        exit={{ opacity: 0, x: -20 }}
                                        transition={{ duration: 0.3 }}
                                        className="mb-10"
                                    >
                                        <h3 className="text-2xl font-semibold text-white mb-6 border-b border-white/20 pb-2">{sections.additional.title}</h3>
                                        <div className="space-y-6">
                                            <div>
                                                <label className="block text-white/80 mb-2 text-sm font-medium">{sections.additional.fields.linkedin}</label>
                                                <input type="url" name="linkedin" value={formData.linkedin} onChange={handleChange} className={inputClasses} disabled={isLoading} placeholder="https://linkedin.com/in/yourprofile" />
                                            </div>
                                            <div>
                                                <label className="block text-white/80 mb-2 text-sm font-medium">{sections.additional.fields.comments}</label>
                                                <textarea name="comments" value={formData.comments} onChange={handleChange} rows={4} className={`${inputClasses} resize-none`} disabled={isLoading} />
                                            </div>
                                        </div>
                                    </motion.div>
                                )}
                            </AnimatePresence>

                            <AnimatePresence>
                                {feedback && status === "error" && (
                                    <motion.p initial={{ opacity: 0, y: -10 }} animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0, y: -10 }} className="mb-6 text-sm font-medium text-red-400">
                                        {feedback}
                                    </motion.p>
                                )}
                            </AnimatePresence>

                            <div className="flex flex-col sm:flex-row justify-between items-center gap-4 mt-8 pt-6 border-t border-white/10">
                                {currentStep > 1 ? (
                                    <button
                                        type="button"
                                        onClick={handlePrev}
                                        disabled={isLoading}
                                        className="px-6 py-3 rounded-full border border-white/20 text-white font-medium hover:bg-white/10 transition-colors disabled:opacity-50"
                                    >
                                        Back
                                    </button>
                                ) : (
                                    <div />
                                )}

                                {currentStep < TOTAL_STEPS ? (
                                    <Button variant="primary" type="submit" className="w-full sm:w-auto px-8">
                                        Next
                                    </Button>
                                ) : (
                                    <Button variant="primary" type="submit" disabled={isLoading} className="relative overflow-hidden w-full sm:w-auto text-lg px-8">
                                        {isLoading ? (
                                            <motion.span initial={{ opacity: 0 }} animate={{ opacity: 1 }} className="flex items-center justify-center">
                                                <svg className="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                                                    <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                Submitting...
                                            </motion.span>
                                        ) : buttonText}
                                    </Button>
                                )}
                            </div>
                        </motion.form>
                    )}
                </AnimatePresence>
            </div>
        </div>
    );
}