"use client";
import { useState, useEffect } from "react";

interface TimeLeft {
    hours: number;
    minutes: number;
    seconds: number;
    diff: number;
}

interface TimeLeftToRedeemProps {
    issuedAt?: string | null;
    expiresAt?: string | null;
}

export const TimeLeftToRedeem: React.FC<TimeLeftToRedeemProps> = ({ issuedAt, expiresAt }) => {
    const [timeLeft, setTimeLeft] = useState<TimeLeft | null>(null);

    useEffect(() => {
        const calculate = (): void => {
            if (!issuedAt || issuedAt === 'null' || issuedAt === 'undefined') {
                setTimeLeft(null);
                return;
            }

            try {
                let dateString = issuedAt;
                if (dateString.includes(' ')) {
                    dateString = dateString.replace(' ', 'T');
                }
                
                const issued = new Date(dateString);
                
                if (isNaN(issued.getTime())) {
                    setTimeLeft(null);
                    return;
                }
                
                // Use expiresAt if provided (for extended rewards)
                let expires;
                if (expiresAt && expiresAt !== 'null' && expiresAt !== 'undefined') {
                    let expiryString = expiresAt;
                    if (expiryString.includes(' ')) {
                        expiryString = expiryString.replace(' ', 'T');
                    }
                    expires = new Date(expiryString);
                } else {
                    expires = new Date(issued.getTime() + 14 * 60 * 60 * 1000);
                }

                const now = new Date();
                const diff = expires.getTime() - now.getTime();

                if (diff <= 0) {
                    setTimeLeft(null);
                    return;
                }

                const hours = Math.floor(diff / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                setTimeLeft({ hours, minutes, seconds, diff });
            } catch (error) {
                console.error('Error calculating time left:', error);
                setTimeLeft(null);
            }
        };

        calculate();
        const timer = setInterval(calculate, 1000);
        return () => clearInterval(timer);
    }, [issuedAt, expiresAt]);

    if (timeLeft === null) {
        return <p className="text-gray-500">⛔ Offer expired</p>;
    }

    const isUrgent = timeLeft.diff < 60 * 60 * 1000;

    return (
        <p className={`text-xl font-bold ${isUrgent ? 'text-red-500 animate-pulse' : 'text-green-500'}`}>
            {timeLeft.hours}h {timeLeft.minutes}m {timeLeft.seconds}s
        </p>
    );
};