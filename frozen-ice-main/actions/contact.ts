"use server";

import { post } from "@/lib/api";

export interface ContactFormPayload {
    full_name: string;
    email: string;
    phone: string;
    subject: string;
    message: string;
}

export interface ContactFormResponse {
    success: boolean;
    message: string;
}

export async function submitContactForm(payload: ContactFormPayload) {
    const response = await fetch('http://127.0.0.1:8000/api/submit-contact', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(payload),
    });
    
    const data = await response.json();
    return data;
}