"use client";

import React, { useEffect, useState, useCallback, memo, useRef } from "react";
import { Reward, ScratchCardProps } from "../types/reward";
import Button from "@/components/ui/button";

const BONUS_CARD_TYPE_ID = 2;
const GRAVITY = 0.6;

const MIST_COLORS = ['#00d4ff', '#0099ff', '#6b5fff', '#ff006e', '#ffbe0b', '#00f5ff'];

interface ExtendedScratchCardProps extends ScratchCardProps {
  scratchLayerImage?: string;
}

interface RewardContentProps {
  reward: Reward;
  onScratchedAndClicked: () => void;
  isBonusCard: boolean;
  isLoading: boolean;
}

interface BirdPhysics {
  x: number;
  y: number;
  vx: number;
  vy: number;
  rotation: number;
}

interface MistParticle {
  id: string;
  x: number;
  y: number;
  vx: number;
  vy: number;
  life: number;
  scale: number;
  color: string;
}

export const ScratchCard: React.FC<ExtendedScratchCardProps> = memo(({
  reward,
  onScratchedAndClicked,
  onScratched,
  isLoading,
}) => {
  // --- 1. RESPONSIVE GAME BOUNDS ---
  const containerRef = useRef<HTMLDivElement>(null);
  const [bounds, setBounds] = useState({ width: 340, height: 380, slingX: 170, slingY: 500 });
  const boundsRef = useRef(bounds); 

  useEffect(() => {
    boundsRef.current = bounds;
  }, [bounds]);

  useEffect(() => {
    if (!containerRef.current) return;
    
    const observer = new ResizeObserver((entries) => {
      const { width } = entries[0].contentRect;
      const height = width * (380 / 340); 
      
      setBounds({
        width,
        height,
        slingX: width / 2,
        slingY: height + 110
      });
    });
    
    observer.observe(containerRef.current);
    return () => observer.disconnect();
  }, []);

  // --- GAME STATE ---
  const [gameState, setGameState] = useState<'idle' | 'aiming' | 'flying' | 'shattered'>('idle');
  const [bird, setBird] = useState<BirdPhysics>({ x: 170, y: 500, vx: 0, vy: 0, rotation: 0 });
  const [dragStart, setDragStart] = useState({ x: 0, y: 0 });
  const [mistParticles, setMistParticles] = useState<MistParticle[]>([]);
  const [impactPoint, setImpactPoint] = useState<{ x: number, y: number } | null>(null);
  const [hasInteracted, setHasInteracted] = useState(false);

  const animationFrameRef = useRef<number | null>(null);

  useEffect(() => {
    if (gameState === 'idle') {
      setBird(prev => ({ ...prev, x: bounds.slingX, y: bounds.slingY }));
    }
  }, [bounds.slingX, bounds.slingY, gameState]);

  // --- 2. DRAG LOGIC (AIMING) ---
  const handlePointerDown = (e: React.PointerEvent) => {
    if (gameState !== 'idle') return;
    if (!hasInteracted) setHasInteracted(true);

    (e.target as HTMLElement).setPointerCapture(e.pointerId);
    setDragStart({ x: e.clientX, y: e.clientY });
    setGameState('aiming');
  };

  const handlePointerMove = (e: React.PointerEvent) => {
    if (gameState !== 'aiming') return;

    const dx = e.clientX - dragStart.x;
    const dy = e.clientY - dragStart.y;

    const maxDrag = bounds.width * 0.32; 

    // FIX 1: Restrict to DOWNWARD pull only. If they drag up, cap it at 0.
    let pullY = Math.max(0, dy);

    // FIX 2: Create a tight V-shaped aiming cone. 
    // This strictly limits horizontal pull based on downward pull,
    // guaranteeing the bird ALWAYS shoots straight into the bounds of the card.
    let pullX = dx;
    const maxHorizontalSpread = pullY * 0.5; // Narrow target ratio
    
    if (pullX > maxHorizontalSpread) pullX = maxHorizontalSpread;
    if (pullX < -maxHorizontalSpread) pullX = -maxHorizontalSpread;

    // Apply the max drag radius boundary
    const dist = Math.sqrt(pullX * pullX + pullY * pullY);
    if (dist > maxDrag) {
      const angle = Math.atan2(pullY, pullX);
      pullX = Math.cos(angle) * maxDrag;
      pullY = Math.sin(angle) * maxDrag;
    }

    setBird({
      x: bounds.slingX + pullX,
      y: bounds.slingY + pullY,
      vx: 0, vy: 0, rotation: 0
    });
  };

  const handlePointerUp = (e: React.PointerEvent) => {
    if (gameState !== 'aiming') return;
    (e.target as HTMLElement).releasePointerCapture(e.pointerId);

    const pullDistX = bird.x - bounds.slingX;
    const pullDistY = bird.y - bounds.slingY;

    // FIX 3: If they didn't pull down at all, cancel the shot
    if (pullDistY <= 0) {
      setBird({ x: bounds.slingX, y: bounds.slingY, vx: 0, vy: 0, rotation: 0 });
      setGameState('idle');
      return;
    }

    const launchVx = -pullDistX * 0.28; 
    const launchVy = -pullDistY * 0.28;

    const speed = Math.sqrt(launchVx * launchVx + launchVy * launchVy);

    if (speed > 6) {
      setBird(prev => ({ ...prev, vx: launchVx, vy: launchVy }));
      setGameState('flying');
    } else {
      setBird({ x: bounds.slingX, y: bounds.slingY, vx: 0, vy: 0, rotation: 0 });
      setGameState('idle');
    }
  };

  // --- 3. SPRAY LOGIC (Atomization) ---
  const triggerSpray = useCallback((impactX: number, impactY: number, power: number) => {
    setGameState('shattered');
    setImpactPoint({ x: impactX, y: impactY });
    
    const newMist: MistParticle[] = [];
    const particleCount = 250; 
    const sprayForce = power * 1.5; 

    for (let i = 0; i < particleCount; i++) {
      const angle = Math.random() * Math.PI * 2;
      const velocity = (Math.random() * 0.6 + 0.4) * sprayForce;
      
      newMist.push({
        id: `mist-${Date.now()}-${i}`,
        x: impactX,
        y: impactY,
        vx: Math.cos(angle) * velocity,
        vy: Math.sin(angle) * velocity - (sprayForce * 0.3),
        life: 0.8 + Math.random() * 0.6, 
        scale: Math.random() * 0.5 + 0.2, 
        color: MIST_COLORS[Math.floor(Math.random() * MIST_COLORS.length)],
      });
    }
    setMistParticles(newMist);

    if (reward?.type_id !== BONUS_CARD_TYPE_ID) {
      setTimeout(() => onScratched(), 800);
    }
  }, [reward?.type_id, onScratched]);

  // --- 4. PHYSICS & COLLISION LOOP ---
  useEffect(() => {
    if (gameState !== 'flying') return;

    const animate = () => {
      const b = boundsRef.current; 

      setBird(prev => {
        const newX = prev.x + prev.vx;
        const newY = prev.y + prev.vy;
        const newVx = prev.vx * 0.99;
        const newVy = prev.vy + GRAVITY;
        const newRot = Math.atan2(newVy, newVx) * (180 / Math.PI);

        if (newY < b.height * 0.63 && newY > 0 && newX > 0 && newX < b.width) {
          triggerSpray(newX, newY, Math.sqrt(newVx * newVx + newVy * newVy));
          return prev;
        }

        if (newY > b.slingY + 200 || newX < -100 || newX > b.width + 100) {
          setGameState('idle');
          return { x: b.slingX, y: b.slingY, vx: 0, vy: 0, rotation: 0 };
        }

        return { x: newX, y: newY, vx: newVx, vy: newVy, rotation: newRot };
      });

      if (gameState === 'flying') {
        animationFrameRef.current = requestAnimationFrame(animate);
      }
    };

    animationFrameRef.current = requestAnimationFrame(animate);
    return () => { if (animationFrameRef.current) cancelAnimationFrame(animationFrameRef.current); };
  }, [gameState, triggerSpray]);

  // --- 5. MIST LOOP ---
  useEffect(() => {
    if (mistParticles.length === 0) return;
    
    let mistFrame: number;
    const animateMist = () => {
      setMistParticles(prev => 
        prev.map(p => ({
          ...p,
          x: p.x + p.vx,
          y: p.y + p.vy,
          vx: p.vx * 0.90, 
          vy: p.vy * 0.90 + 0.08, 
          life: p.life - 0.02, 
          scale: p.scale + 0.03 
        })).filter(p => p.life > 0)
      );
      mistFrame = requestAnimationFrame(animateMist);
    };
    
    mistFrame = requestAnimationFrame(animateMist);
    return () => cancelAnimationFrame(mistFrame);
  }, [mistParticles.length]);

  if (!reward) return null;
  const isBonusCard = reward.type_id === BONUS_CARD_TYPE_ID;

  return (
    <div 
      ref={containerRef} 
      className="relative w-full max-w-[380px] mx-auto flex flex-col items-center select-none touch-none px-2 sm:px-0 transition-all duration-300"
      style={{ height: bounds.slingY + 80 }} 
    >
      
      {/* --- THE REWARD CARD --- */}
      <div 
        className="absolute top-4 w-full group z-10"
        style={{ height: bounds.height }}
      >
        <div className="absolute inset-0 w-full h-full bg-[#0F172A] rounded-[22px] flex flex-col items-center justify-center border border-white/10 shadow-2xl overflow-hidden">
          <RewardContent reward={reward} onScratchedAndClicked={onScratchedAndClicked} isBonusCard={isBonusCard} isLoading={isLoading} />
        </div>

        <div 
          className={`
            absolute inset-0 w-full h-full rounded-[22px] z-20 
            flex flex-col items-center justify-center shadow-inner
            transition-all duration-700 ease-out pointer-events-none
            overflow-hidden
          `}
          style={{
            transformOrigin: impactPoint ? `${impactPoint.x}px ${impactPoint.y}px` : 'center center',
            transform: gameState === 'shattered' ? 'scale(1.3)' : 'scale(1)', 
            filter: gameState === 'shattered' ? 'blur(35px)' : 'blur(0px)', 
            opacity: gameState === 'shattered' ? 0 : 1,
            background: `
              linear-gradient(135deg, 
                #00d4ff 0%,
                #0099ff 25%,
                #6b5fff 50%,
                #ff006e 75%,
                #ffbe0b 100%)
            `,
            backgroundSize: '400% 400%',
            animation: 'gradientShift 6s ease infinite',
          }}
        >
          <div className="absolute inset-0 opacity-40" style={{
            background: 'radial-gradient(circle at 30% 30%, rgba(255,255,255,0.4), transparent 50%), radial-gradient(circle at 70% 70%, rgba(0,0,0,0.2), transparent 50%)',
          }}></div>
          
          <div className="absolute inset-0 overflow-hidden">
            <div className="absolute w-3 h-3 bg-white rounded-full opacity-60 animate-pulse" style={{left: '20%', top: '30%', animation: 'float 4s ease-in-out infinite'}}></div>
            <div className="absolute w-2 h-2 bg-cyan-200 rounded-full opacity-50 animate-pulse" style={{left: '75%', top: '25%', animation: 'float 5s ease-in-out infinite'}}></div>
            <div className="absolute w-2.5 h-2.5 bg-purple-200 rounded-full opacity-55 animate-pulse" style={{left: '15%', top: '70%', animation: 'float 6s ease-in-out infinite'}}></div>
            <div className="absolute w-2 h-2 bg-pink-200 rounded-full opacity-60 animate-pulse" style={{left: '85%', top: '75%', animation: 'float 4.5s ease-in-out infinite'}}></div>
          </div>

          <div className="absolute bottom-16 w-full text-center z-10">
            <span className="text-white font-bold text-[14px] sans-serif tracking-widest bg-black/40 px-4 py-2 rounded-full backdrop-blur-md shadow-lg border border-white/30">
              ✦ AIM TO REVEAL ✦
            </span>
          </div>
        </div>

        {gameState === 'shattered' && impactPoint && (
          <div 
            className="absolute z-30 rounded-full animate-shockwave pointer-events-none"
            style={{
              left: `${impactPoint.x}px`,
              top: `${impactPoint.y}px`,
              transform: 'translate(-50%, -50%)',
              borderColor: 'rgba(0, 212, 255, 0.6)',
              borderStyle: 'solid',
              boxShadow: '0 0 30px rgba(0, 212, 255, 0.5), 0 0 60px rgba(107, 95, 255, 0.3)'
            }}
          />
        )}
      </div>

      {/* --- MIST PARTICLES --- */}
      {mistParticles.map(particle => (
        <div
          key={particle.id}
          className="absolute z-50 rounded-full pointer-events-none"
          style={{
            left: `${particle.x}px`,
            top: `${particle.y + 16}px`, 
            width: '6px',
            height: '6px',
            backgroundColor: particle.color,
            opacity: particle.life * 0.7, 
            transform: `translate(-50%, -50%) scale(${particle.scale})`,
            boxShadow: `0 0 10px ${particle.color}`
          }}
        />
      ))}

      {/* --- THE SLINGSHOT BASE --- */}
      <div 
        className={`absolute w-full flex justify-center z-0 pointer-events-none transition-opacity duration-500 ${
          gameState === 'shattered' ? 'opacity-0' : 'opacity-100'
        }`}
        style={{ top: bounds.slingY - 20 }}
      >
        <div className="relative w-40 h-32">
          <div className="absolute left-6 top-0 w-4 h-24 bg-amber-900 rounded-full shadow-[inset_-2px_0_10px_rgba(0,0,0,0.5)]"></div>
          <div className="absolute right-6 top-0 w-4 h-24 bg-amber-900 rounded-full shadow-[inset_-2px_0_10px_rgba(0,0,0,0.5)]"></div>
          {gameState !== 'shattered' && (
            <svg className="absolute inset-0 w-full h-full overflow-visible" z-index="10">
              <line x1={bird.x - (bounds.width / 2 - 80)} y1={bird.y - bounds.slingY + 20} x2="30" y2="10" stroke="#451a03" strokeWidth="6" strokeLinecap="round" />
              <line x1={bird.x - (bounds.width / 2 - 80)} y1={bird.y - bounds.slingY + 20} x2="130" y2="10" stroke="#78350f" strokeWidth="6" strokeLinecap="round" />
            </svg>
          )}
        </div>
      </div>

      {/* --- TUTORIAL --- */}
      {!hasInteracted && gameState === 'idle' && (
        <div 
          className="absolute z-40 pointer-events-none flex flex-col items-center"
          style={{
            left: `${bounds.slingX}px`,
            top: `${bounds.slingY - 40}px`,
            transform: 'translate(-50%, -50%)'
          }}
        >
          <div className="mb-4 whitespace-nowrap bg-indigo-900/90 text-white px-4 py-1.5 rounded-full text-[11px] font-black tracking-widest border border-indigo-400/50 shadow-[0_0_15px_rgba(79,70,229,0.5)] animate-pulse">
            PULL DOWN & RELEASE
          </div>
          <div className="animate-tutorial-drag flex flex-col items-center">
            <span className="text-4xl drop-shadow-[0_4px_8px_rgba(0,0,0,0.6)]">👆</span>
            <div className="w-1.5 h-16 bg-gradient-to-b from-white/80 to-transparent rounded-full mt-1 opacity-60"></div>
          </div>
        </div>
      )}

      {/* --- THE BIRD --- */}
      {gameState !== 'shattered' && (
        <div
          className="absolute w-16 h-16 z-30 transition-none"
          style={{
            left: `${bird.x - 32}px`,
            top: `${bird.y - 32}px`,
            transform: `rotate(${bird.rotation}deg)`,
            cursor: gameState === 'aiming' ? 'grabbing' : 'grab'
          }}
          onPointerDown={handlePointerDown}
          onPointerMove={handlePointerMove}
          onPointerUp={handlePointerUp}
          onPointerCancel={handlePointerUp}
        >
          <svg viewBox="0 0 100 100" className="w-full h-full drop-shadow-2xl">
            <circle cx="50" cy="55" r="32" fill="#FF6B35" />
            <circle cx="50" cy="28" r="26" fill="#FF6B35" />
            <polygon points="74,28 92,23 76,35" fill="#FFD700" />
            <circle cx="41" cy="23" r="6" fill="#000" />
            <circle cx="59" cy="23" r="6" fill="#000" />
            <circle cx="42" cy="23" r="3" fill="#FFF" />
            <circle cx="60" cy="23" r="3" fill="#FFF" />
            <path d="M 36 13 Q 41 10 46 13" stroke="#000" strokeWidth="2.5" fill="none" strokeLinecap="round" />
            <path d="M 54 13 Q 59 10 64 13" stroke="#000" strokeWidth="2.5" fill="none" strokeLinecap="round" />
            <ellipse cx="24" cy="50" rx="11" ry="19" fill="#FF5722" opacity="0.85" />
            <ellipse cx="76" cy="50" rx="11" ry="19" fill="#FF5722" opacity="0.85" />
            <path d="M 18 62 Q 8 68 12 85" stroke="#FF5722" strokeWidth="7" fill="none" strokeLinecap="round" />
          </svg>
        </div>
      )}

      <style jsx>{`
        @keyframes shockwave {
          0% { width: 0px; height: 0px; opacity: 1; border-width: 15px; }
          100% { width: 500px; height: 500px; opacity: 0; border-width: 1px; }
        }
        .animate-shockwave { animation: shockwave 0.5s ease-out forwards; }
        @keyframes gradientShift { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-15px); } }
        @keyframes tutorial-drag { 0% { transform: translateY(0px) scale(1); opacity: 0; } 15% { transform: translateY(0px) scale(0.85); opacity: 1; } 70% { transform: translateY(70px) scale(0.85); opacity: 1; } 85% { transform: translateY(70px) scale(1); opacity: 0; } 100% { transform: translateY(70px) scale(1); opacity: 0; } }
        .animate-tutorial-drag { animation: tutorial-drag 2.5s ease-in-out infinite; }
      `}</style>
    </div>
  );
});

ScratchCard.displayName = "ScratchCard";

const RewardContent: React.FC<RewardContentProps> = memo(({ reward, onScratchedAndClicked, isBonusCard, isLoading }) => {
  return (
    <div className="flex flex-col items-center px-6 text-center z-10 relative">
      <div className="relative mb-6">
        <div className="absolute inset-0 bg-indigo-500 blur-[30px] opacity-30 rounded-full animate-pulse"></div>
        <img src={"/assets/images/rewards/claimed-reward.webp"} className={`relative z-10 w-24 h-24 object-contain drop-shadow-2xl ${isBonusCard ? "grayscale" : ""}`} alt="Reward Icon" />
      </div>
      <div className="space-y-1 mb-8">
        <p className="text-gray-300 text-[10px] font-bold uppercase tracking-[0.2em] drop-shadow-md">
          {isBonusCard ? "Bonus Item" : "New Reward Unlocked"}
        </p>
        <h3 className={`text-2xl font-black leading-tight drop-shadow-lg ${isBonusCard ? "text-slate-100" : "text-yellow-400"}`}>{reward.message}</h3>
      </div>
      <Button onClick={onScratchedAndClicked} size="sm" isLoading={isLoading} variant={isBonusCard ? "secondary" : "primary"} className="min-w-[160px] rounded-xl font-bold shadow-[0_0_20px_rgba(250,204,21,0.4)] transition-transform active:scale-95">
        {isBonusCard ? "View Rewards" : "Claim Reward"}
      </Button>
    </div>
  );
});
RewardContent.displayName = "RewardContent";