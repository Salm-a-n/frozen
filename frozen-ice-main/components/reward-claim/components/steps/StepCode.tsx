"use client";
import React, { useState } from "react";
import { StepCodeProps } from "../../types/reward";
import { Button } from "@/components/ui/button";
import SplitCodeInput from "../SplitCodeInput";
import { IceCream } from "lucide-react";

export const StepCode: React.FC<StepCodeProps> = ({ handleCodeVerification, error, isLoading }) => {
  const [code, setCode] = useState("");
  
  return (
    <div className="animate-fade-in relative z-20">
      <div className="text-center mb-8">
        <h1 className="text-[#593673] md:text-[42px] text-[32px] font-bold mb-3 tracking-tight font-pacifico text-shadow-lg">
          Welcome to Frozen
        </h1>
        
        <p className="text-[#475436] text-[26px] font-bold mb-4 tracking-tight font-serif text-shadow-md">
          The Coolest Way to Enjoy Fresh Flavors!
        </p>
        
        <p className="text-gray-800 text-[18px] font-medium mb-4 tracking-tight font-serif">
          You’ll find your unique code on your ice cream pack<br/>or salad bowl.
        </p>
        
        <p className="text-[#d6a033] text-[18px] font-bold mb-6 tracking-tight font-serif text-shadow-sm">
          Enter it below to unlock your reward!
        </p>
      </div>

      {/* Cleaned up section: Diamond, Label, and Inputs grouped together */}
      <div className="flex flex-col items-center mb-4">
        {/* Small decorative diamond */}
        <div className="flex items-center w-full mb-3 opacity-60">
  <div className="flex-1 h-px bg-gray-400"></div>
  <div className="px-3 text-gray-500">
    <IceCream className="w-5 h-5" strokeWidth={1.5} />
  </div>
  <div className="flex-1 h-px bg-gray-400"></div>
</div>
        <div className="flex justify-center">
          <SplitCodeInput
            length={6}
            value={code}
            error={error}
            onChange={(e: React.ChangeEvent<HTMLInputElement>) => setCode(e.target.value)}
            onKeyDown={(e: React.KeyboardEvent<HTMLInputElement>) => e.key === "Enter" && handleCodeVerification(code)}
          />
        </div>
      </div>

      <div className="mt-8 flex justify-center">
        <Button 
          isLoading={isLoading} 
          onClick={() => handleCodeVerification(code)}
          className="bg-[#d6a033] text-white hover:bg-[#c4902b] rounded-[2rem] px-10 py-6 text-lg font-serif shadow-md transition-all border-none"
        >
          Verify & Continue &rarr;
        </Button>
      </div>
    </div>
  );
};