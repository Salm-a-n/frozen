"use client";
import React, { useState, useEffect } from "react";
import { Step, Reward, UserInfo, AuthUser } from "./types/reward";
import { StarBackground } from "./components/StarBackground";
import { Confetti } from "./components/Confetti";
import { AuthGate } from "./components/AuthGate";
import { StepCode } from "./components/steps/StepCode";
import { StepUserInfo } from "./components/steps/StepUserInfo";
import { StepScratch } from "./components/steps/StepScratch";
import { StepCongrats } from "./components/steps/StepCongrats";
import { claimReward, getRandomReward, getUserReward, verifyCode } from "./lib/reward-apis-client";
import { AllRewards } from "./components/steps/AllRewards";

export const RewardClaimApp: React.FC = () => {
  const [authUser, setAuthUser] = useState<AuthUser | null>(null);
  const [step, setStep] = useState<Step>(1);
  const [reward, setReward] = useState<Reward | null>(null);
  const [claimedCode, setClaimedCode] = useState("");
  const [userInfo, setUserInfo] = useState<UserInfo>({ name: "", email: "" });
  const [showConfetti, setShowConfetti] = useState(false);
  const [isLoadingScratch, setIsLoadingScratch] = useState(false);
  const [userRewards, setUserRewards] = useState<any>(null);
  const [error, setError] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(false);

  useEffect(() => {
    try {
      const token = localStorage.getItem("memberToken");
      const id = localStorage.getItem("login_id");
      const name = localStorage.getItem("name");
      const game_level = localStorage.getItem("start_level");

      if (token && id && name) {
        // FIXED: Added 'as AuthUser' to resolve the TypeScript error
        const user = { 
          token, 
          id, 
          name, 
          game_level: game_level || "1", 
          email: "", 
          createdAt: "" 
        } as AuthUser;
        
        setAuthUser(user);

        const savedRewards = localStorage.getItem("memberAvailableRewards");
        if (savedRewards) {
          setUserRewards(JSON.parse(savedRewards));
          setStep(5); // Jump straight to the dashboard if already logged in with saved rewards
        }
      }
    } catch (e) {
      console.error("Failed to restore session", e);
    }
  }, []);

  const handleAuthenticated = async (user: AuthUser) => {
    setAuthUser(user);
    localStorage.setItem("memberToken", user.token);
    localStorage.setItem("login_id", user.id);
    localStorage.setItem("name", user.name);
    localStorage.setItem("start_level", user.game_level);
    localStorage.setItem("justLoggedIn", "yes");
    
    // NEW LOGIC: Did they enter a code, or just log in directly?
    if (claimedCode) {
      // They entered a code! Give them the scratch card.
      setIsLoading(true);
      const { data, error } = await getRandomReward(user.id);
      setIsLoading(false);
      
      if (data && data.status) {
        setReward(data.reward);
        setStep(3);
      }
      if (error) setError(error);
      
    } else {
      // They just clicked "Login here" directly. Take them to the dashboard.
      setIsLoading(true);
      const { data: user_reward_data } = await getUserReward(user.id);
      setIsLoading(false);
      
      if (user_reward_data) {
        setUserRewards(user_reward_data);
        localStorage.setItem("memberAvailableRewards", JSON.stringify(user_reward_data));
      }
      setStep(5);
    }
  };

  const handleCodeVerification = async (code: string) => {
    setIsLoading(true);
    const { data, error: apiError } = await verifyCode(code);
    setIsLoading(false);
    
    if (apiError || !data) {
      const errorMessage = typeof apiError === "object" && apiError !== null
        ? ((apiError as any).message || (apiError as any).error || JSON.stringify(apiError))
        : (apiError || "Invalid response");
      setError(errorMessage as string);
      return;
    }
    
    setClaimedCode(code);
    setReward(data.reward);
    
    // If they are ALREADY logged in when they verify a code, skip auth and go to scratch card
    if (authUser) {
       setStep(3);
    } else {
       setStep(2); // Go to Auth Gate
    }
  };

  const handleUserInfoSuccess = (info: UserInfo) => {
    setUserInfo(info);
    setStep(4);
  };

  const handleScratched = () => {
    setShowConfetti(true);
  };

  const handleScratchedClaimSubmit = async () => {
    if (!authUser) return;
    setIsLoadingScratch(true);
    
    const { data: claimed_data } = await claimReward(authUser.id);
    if (claimed_data) {
      localStorage.setItem("memberClaimedReward", JSON.stringify(claimed_data.reward));
    }
    
    const { data: user_reward_data } = await getUserReward(authUser.id);
    if (user_reward_data) {
      setUserRewards(user_reward_data);
      localStorage.setItem("memberAvailableRewards", JSON.stringify(user_reward_data));
    }
    
    setIsLoadingScratch(false);
    setStep(5);
  };

   const handleReset = async () => {
    if (authUser) {
      try {
        await fetch("/api/logout", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ userId: authUser.id, token: authUser.token })
        });
      } catch (err) {
        console.error("Failed to log out from the server:", err);
      }
    }

    // Fully clear out all authentication and session data from localStorage
    localStorage.removeItem("memberToken");
    localStorage.removeItem("login_id");
    localStorage.removeItem("name");
    localStorage.removeItem("start_level");
    localStorage.removeItem("justLoggedIn");
    localStorage.removeItem("memberClaimedReward");
    localStorage.removeItem("memberAvailableRewards");
    
    // Reset state variables
    setStep(1);
    setReward(null);
    setClaimedCode("");
    setUserInfo({ name: "", email: "" });
    setAuthUser(null);
  };

  return (
    <div className="min-h-screen flex items-center justify-center p-5 font-serif relative overflow-hidden">
      <StarBackground />
      {showConfetti && <Confetti />}

<div className="w-full max-w-2xl bg-transparent  border border-white/100 rounded-[2.5rem] px-6 lg:px-12 py-10 shadow-[0_8px_32px_rgba(0,0,0,0.2)] relative z-10 box-border ">
        {step === 1 && (
          <>
            <StepCode
              handleCodeVerification={handleCodeVerification}
              error={error}
              isLoading={isLoading}
            />
            {/* <div className="text-center mt-5">
              <p style={{ color: "#651243" }} className="text-sm font-medium">
                Already a customer?{" "}
                <button
                  onClick={() => setStep(2 as Step)}
                  style={{ color: "#F59E0B" }}
                  className="font-bold underline underline-offset-4 hover:opacity-75 transition-opacity text-sm"
                >
                  Login here →
                </button>
              </p>
            </div> */}


            <div className="text-center mt-6 text-sm text-gray-600">
        Already a customer?{' '}
        <button
                  onClick={() => setStep(2 as Step)}
        className="text-[#593673] font-bold underline hover:text-[#412654] transition-colors  hover:opacity-75">
          Login here →
        </button>
      </div>
          </>
        )}

        {step === 2 && (
          <AuthGate onAuthenticated={handleAuthenticated} />
        )}

        {step >= 3 && authUser && (
          <>
            {step === 3 && reward && (
              <StepScratch reward={reward} onScratchedAndClicked={handleScratchedClaimSubmit} onScratched={handleScratched} isLoading={isLoadingScratch} />
            )}
            {step === 4 && reward && (
              <StepCongrats
                reward={reward}
                name={userInfo.name}
                email={userInfo.email}
                code={claimedCode}
                onReset={handleReset}
              />
            )}
            {step === 5 && (
              <AllRewards user={authUser} userRewards={userRewards} onReset={handleReset} />
            )}
          </>
        )}
      </div>
    </div>
  );
};