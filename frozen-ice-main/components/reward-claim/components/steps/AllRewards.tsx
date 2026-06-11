"use client";
import React, { useEffect, useState, useCallback, useRef } from "react";
import { AllRewardsProps } from "../../types/reward";
import { Clock, AlertCircle } from "lucide-react";
import { TimeLeftToRedeem } from "./time-left-to-redeem";

interface Reward {
  id: number;
  reward_type_id: number;
  claimed_status: number;
  admin_status: string;
  is_expired?: boolean;
  claimed_at?: string | null;
  claimed_update_at?: string | null;
  created_at?: string;
  expires_at?: string | null;
  extended_hours?: number;
  last_extended_at?: string | null;
  reward?: {
    message: string;
  };
  message?: string;
}

export const AllRewards: React.FC<AllRewardsProps> = ({
  user,
  userRewards,
  onReset,
}: AllRewardsProps) => {
  const [activeRewards, setActiveRewards] = useState<Reward[]>([]);
  const [historyRewards, setHistoryRewards] = useState<Reward[]>([]);
  const [loading, setLoading] = useState<boolean>(true);
  
  const isMountedRef = useRef<boolean>(true);
  const pollingIntervalRef = useRef<NodeJS.Timeout | null>(null);
  const isPollingRef = useRef<boolean>(false);

  const API_BASE_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000';

  const organizeRewards = useCallback(async (showLoading: boolean = true, isPolling: boolean = false) => {
    if (!user?.id || !isMountedRef.current) return;
    
    try {
      if (showLoading && !isPolling) setLoading(true);
      
      const response = await fetch(`${API_BASE_URL}/api/get-reward-by-user`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ login_id: user.id })
      });
      const data = await response.json();

      if (!isMountedRef.current) return;

      if (data.success) {
        const active: Reward[] = [];
        const history: Reward[] = [];

        if (data.latest && data.latest !== null) {
          active.push(data.latest);
        }

        if (data.rewards && Array.isArray(data.rewards) && data.rewards.length > 0) {
          data.rewards.forEach((reward: Reward) => {
            history.push(reward);
          });
        }

        const uniqueHistory = Array.from(
          new Map(history.map(reward => [reward.id, reward])).values()
        );

        const sortedHistory = uniqueHistory.sort((a, b) => {
          const dateA = new Date(a.claimed_at || a.claimed_update_at || a.created_at || '');
          const dateB = new Date(b.claimed_at || b.claimed_update_at || b.created_at || '');
          return dateB.getTime() - dateA.getTime();
        });

        const lastThreeHistory = sortedHistory.slice(0, 3);

        setActiveRewards(active);
        setHistoryRewards(lastThreeHistory);
      }
    } catch (error) {
      console.error('Error fetching reward updates:', error);
    } finally {
      if (isMountedRef.current && showLoading && !isPolling) {
        setLoading(false);
      }
    }
  }, [user?.id, API_BASE_URL]);

  useEffect(() => {
    isMountedRef.current = true;
    organizeRewards(true, false);
    
    return () => {
      isMountedRef.current = false;
      if (pollingIntervalRef.current) {
        clearInterval(pollingIntervalRef.current);
        pollingIntervalRef.current = null;
      }
    };
  }, [organizeRewards]);

  useEffect(() => {
    if (userRewards && isMountedRef.current) {
      organizeRewards(false, false);
    }
  }, [userRewards, organizeRewards]);

  useEffect(() => {
    if (pollingIntervalRef.current) {
      clearInterval(pollingIntervalRef.current);
      pollingIntervalRef.current = null;
      isPollingRef.current = false;
    }
    
    if (activeRewards.length > 0 && isMountedRef.current) {
      isPollingRef.current = true;
      pollingIntervalRef.current = setInterval(() => {
        if (isMountedRef.current) {
          organizeRewards(false, true);
        }
      }, 30000);
    }
    
    return () => {
      if (pollingIntervalRef.current) {
        clearInterval(pollingIntervalRef.current);
        pollingIntervalRef.current = null;
        isPollingRef.current = false;
      }
    };
  }, [activeRewards.length, organizeRewards]);

  // Force stop loading after 5 seconds
  useEffect(() => {
    const timeout = setTimeout(() => {
      if (loading) {
        console.log('Force stopping loading...');
        setLoading(false);
      }
    }, 5000);
    
    return () => clearTimeout(timeout);
  }, [loading]);

  if (loading && activeRewards.length === 0 && historyRewards.length === 0) {
    return (
      <div className="animate-fade-in text-center">
        <div className="flex justify-center items-center py-20">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-yellow-500"></div>
        </div>
      </div>
    );
  }

  return (
    <div className="animate-fade-in text-center">
      <div className="text-center mb-8">
        <h1 className="text-[#FFC608] md:text-[42px] text-[32px] font-bold mb-4 tracking-tight font-pacifico text-shadow-lg">
          My Frozen Rewards
        </h1>
        <p className="text-yellow-500 text-[26px] mb-4 tracking-tight font-josefin-sans text-shadow-md">
          Your golden treats are waiting — check which ones are still chilled and which have melted away
        </p>
      </div>

      <div className="flex flex-col md:flex-row bg-[#3b0643] py-5 rounded-3xl gap-4">
        <div className="w-full md:w-1/2 p-4">
          {activeRewards.length > 0 ? (
            <ActiveClaimedReward userActiveReward={activeRewards[0]} />
          ) : (
            <div className="flex flex-col items-center text-center gap-4 py-8">
              <AlertCircle className="w-12 h-12 text-yellow-500" />
              <h2 className="text-xl font-semibold text-yellow-300">No Active Rewards</h2>
              <p className="text-yellow-500/70">You don't have any active rewards at the moment</p>
            </div>
          )}
        </div>

        <div className="w-full md:w-1/2 p-4">
          <OtherRewards historyRewards={historyRewards} totalCount={userRewards?.rewards?.length || 0} />
        </div>
      </div>

      <p className="text-yellow-500 text-[26px] mb-4 tracking-tight font-josefin-sans text-shadow-md pt-4">
         Each reward remains valid for 24 hours from the moment you claim it. 
    Make sure to enjoy it before it melts!
      </p>

      <div className="flex justify-center mt-6">
        <button
          type="button"
          onClick={onReset}
          className="px-6 py-2 text-sm font-bold rounded-xl transition-all duration-300 btn-outline bg-[var(--btn-outline-bg)] text-yellow-500 border-2 border-[var(--btn-outline-border)] cursor-pointer"
        >
          Log Out
        </button>
      </div>
    </div>
  );
};

const ActiveClaimedReward = ({ userActiveReward }: { userActiveReward: Reward }) => {
  const formatDate = (dateStr?: string | null): string => {
    if (!dateStr) return 'Unknown date';
    try {
      const date = new Date(dateStr.replace(' ', 'T'));
      if (isNaN(date.getTime())) return 'Unknown date';
      return date.toLocaleString('en-US', { dateStyle: 'full', timeStyle: 'medium' });
    } catch {
      return 'Unknown date';
    }
  };

  const claimedAt = formatDate(userActiveReward?.claimed_at);
  const adminStatus = userActiveReward?.admin_status;
  const isClaimedByAdmin = adminStatus === 'claimed';
  const isExpired = userActiveReward?.is_expired;
  const isFunWin = userActiveReward?.reward_type_id === 2;

  if (isFunWin) {
    return (
      <div className="flex flex-col items-center text-center gap-4">
        <h2 className="text-xl font-semibold text-gray-400">🎲 Try Again!</h2>
        <img
          src="/assets/images/rewards/claimed-reward.webp"
          alt="Try again"
          className="w-40 h-auto grayscale opacity-50"
        />
        <h4 className="text-lg font-medium text-gray-400">
          {userActiveReward?.reward?.message || userActiveReward?.message}
        </h4>
        <div className="bg-gray-600/30 border border-gray-500 rounded-lg p-3 max-w-md">
          <p className="text-gray-300">
            Better luck next time! Scan a new code to try again.
          </p>
        </div>
      </div>
    );
  }

  if (isClaimedByAdmin) {
    return (
      <div className="flex flex-col items-center text-center gap-4">
        <h2 className="text-xl font-semibold text-green-400">
          ✅ Reward Claimed at Store
        </h2>
        <img
          src="/assets/images/rewards/claimed-reward.webp"
          alt="Claimed reward"
          className="w-40 h-auto"
        />
        <h4 className="text-lg font-medium">
          {userActiveReward?.reward?.message || userActiveReward?.message}
        </h4>
        <div className="bg-green-600/30 border border-green-500 rounded-lg p-3 max-w-md">
          <p className="text-green-300 font-semibold">
            🎉 You claimed this reward at the store!
          </p>
          <p className="text-sm text-green-300/80 mt-2">
            Claimed at: <strong>{claimedAt}</strong>
          </p>
        </div>
        {userActiveReward?.extended_hours && userActiveReward.extended_hours > 0 && (
          <div className="text-xs text-blue-300 bg-blue-600/20 p-2 rounded">
            ⏰ Extended by {userActiveReward.extended_hours} hours by store
          </div>
        )}
      </div>
    );
  }

  if (isExpired) {
    const expiredOn = userActiveReward?.expires_at 
      ? new Date(userActiveReward.expires_at.replace(' ', 'T')).toLocaleString()
      : 'Unknown date';
    
    return (
      <div className="flex flex-col items-center text-center gap-4">
        <h2 className="text-xl font-semibold text-red-400">
          ⛔ Reward Expired
        </h2>
        <img
          src="/assets/images/rewards/claimed-reward.webp"
          alt="Expired reward"
          className="w-40 h-auto grayscale"
        />
        <h4 className="text-lg font-medium text-gray-400">
          {userActiveReward?.reward?.message || userActiveReward?.message}
        </h4>
        <div className="bg-red-600/30 border border-red-500 rounded-lg p-3 max-w-md">
          <p className="text-red-300 font-semibold">
            This reward has expired and can no longer be redeemed.
          </p>
          <p className="text-sm text-red-300/80 mt-2">
            Expired on: <strong>{expiredOn}</strong>
          </p>
        </div>
      </div>
    );
  }

  return (
    <div className="flex flex-col items-center text-center gap-4">
      <h2 className="text-xl font-semibold text-yellow-400">
        🎁 Active Reward
      </h2>
      <img
        src="/assets/images/rewards/claimed-reward.webp"
        alt="Active reward"
        className="w-40 h-auto"
      />
      <h4 className="text-lg font-medium">
        {userActiveReward?.reward?.message || userActiveReward?.message}
      </h4>
      <p className="max-w-md">
        You claimed this reward at <br /><strong>{claimedAt}</strong>. 
        Redeem it at any Frozen outlet or online checkout.
      </p>
      <span className="flex items-center gap-2 text-sm">
        <Clock />
        Time Left to Redeem:
      </span>
      <TimeLeftToRedeem 
        issuedAt={userActiveReward?.claimed_at} 
        expiresAt={userActiveReward?.expires_at} 
      />
      {userActiveReward?.extended_hours && userActiveReward.extended_hours > 0 && (
        <div className="text-xs text-blue-300 bg-blue-600/20 p-2 rounded">
          ⏰ Extended by {userActiveReward.extended_hours} hours by store
        </div>
      )}
    </div>
  );
};

const OtherRewards = ({ historyRewards, totalCount }: { historyRewards: Reward[], totalCount: number }) => {
  
  const formatDate = (dateStr?: string | null): string => {
    if (!dateStr) return 'Unknown date';
    try {
      const date = new Date(dateStr.replace(' ', 'T'));
      if (isNaN(date.getTime())) return 'Unknown date';
      return date.toLocaleDateString();
    } catch {
      return 'Unknown date';
    }
  };

  if (historyRewards.length === 0) {
    return (
      <div className="space-y-6">
        <h2 className="text-2xl font-semibold text-center">History</h2>
        <p className="text-center text-yellow-500/70">No claimed or expired rewards yet</p>
      </div>
    );
  }

  const claimedRewards = historyRewards.filter((r: Reward) => r.admin_status === 'claimed');
  const expiredRewards = historyRewards.filter((r: Reward) => r.is_expired === true && r.admin_status !== 'claimed');
  const funWins = historyRewards.filter((r: Reward) => r.reward_type_id === 2);
  
  const sortedDisplay = [...claimedRewards, ...expiredRewards, ...funWins];
  
  const topRowRewards = sortedDisplay.slice(0, 2);
  const bottomRowReward = sortedDisplay[2];

  return (
    <div className="space-y-6">
      <h2 className="text-2xl font-semibold text-center">
        Last {historyRewards.length} Reward{historyRewards.length > 1 ? 's' : ''}
      </h2>

      <div className="flex flex-col items-center gap-4">
        <div className="grid grid-cols-2 gap-4 w-full">
          {topRowRewards.map((reward: Reward, index: number) => {
            const isExpired = reward.is_expired === true && reward.admin_status !== 'claimed';
            const isClaimed = reward.admin_status === 'claimed';
            const isFunWin = reward.reward_type_id === 2;
            
            return (
              <div 
                key={`${reward.id}-${index}`} 
                className={`p-4 text-center rounded-lg ${
                  isFunWin ? 'bg-gray-800/30' : (isExpired ? 'bg-gray-800/30' : 'bg-green-900/20')
                }`}
              >
                <img
                  src='/assets/images/rewards/claimed-reward.webp'
                  alt={reward.reward?.message || reward.message || 'Reward'}
                  className={`mx-auto mb-3 w-24 h-auto ${
                    isExpired || isFunWin ? "grayscale opacity-50" : ""
                  }`}
                />
                <p className={`text-sm font-medium ${
                  isExpired || isFunWin ? "text-gray-400" : "text-green-300"
                }`}>
                  {reward.reward?.message || reward.message || 'Reward'}
                </p>
                {isExpired && (
                  <span className="inline-block text-xs text-red-400 mt-2">⛔ Expired</span>
                )}
                {isClaimed && (
                  <span className="inline-block text-xs text-green-400 mt-2">✅ Redeemed</span>
                )}
                {isFunWin && (
                  <span className="inline-block text-xs text-gray-400 mt-2">🎲 Try again</span>
                )}
                <p className="text-xs text-gray-500 mt-2">
                  {formatDate(reward.claimed_at || reward.claimed_update_at || reward.created_at)}
                </p>
              </div>
            );
          })}
          {topRowRewards.length === 1 && (
            <div className="p-4 text-center rounded-lg opacity-0"></div>
          )}
        </div>

        {bottomRowReward && (
          <div className="flex justify-center w-full">
            <div className="w-full md:w-1/2">
              {(() => {
                const isExpired = bottomRowReward.is_expired === true && bottomRowReward.admin_status !== 'claimed';
                const isClaimed = bottomRowReward.admin_status === 'claimed';
                const isFunWin = bottomRowReward.reward_type_id === 2;
                
                return (
                  <div 
                    className={`p-4 text-center rounded-lg ${
                      isFunWin ? 'bg-gray-800/30' : (isExpired ? 'bg-gray-800/30' : 'bg-green-900/20')
                    }`}
                  >
                    <img
                      src='/assets/images/rewards/claimed-reward.webp'
                      alt={bottomRowReward.reward?.message || bottomRowReward.message || 'Reward'}
                      className={`mx-auto mb-3 w-24 h-auto ${
                        isExpired || isFunWin ? "grayscale opacity-50" : ""
                      }`}
                    />
                    <p className={`text-sm font-medium ${
                      isExpired || isFunWin ? "text-gray-400" : "text-green-300"
                    }`}>
                      {bottomRowReward.reward?.message || bottomRowReward.message || 'Reward'}
                    </p>
                    {isExpired && <span className="inline-block text-xs text-red-400 mt-2">⛔ Expired</span>}
                    {isClaimed && <span className="inline-block text-xs text-green-400 mt-2">✅ Redeemed</span>}
                    {isFunWin && <span className="inline-block text-xs text-gray-400 mt-2">🎲 Try again</span>}
                    <p className="text-xs text-gray-500 mt-2">
                      {formatDate(bottomRowReward.claimed_at || bottomRowReward.claimed_update_at || bottomRowReward.created_at)}
                    </p>
                  </div>
                );
              })()}
            </div>
          </div>
        )}
      </div>
      
      {totalCount > historyRewards.length && (
        <p className="text-center text-xs text-gray-500 mt-2">
          + {totalCount - historyRewards.length} more {totalCount - historyRewards.length === 1 ? 'reward' : 'rewards'} in history
        </p>
      )}
    </div>
  );
};