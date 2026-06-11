"use client";
import { useRef, useState, useCallback, useEffect } from "react";
import { UseScratchReturn } from "../types/reward";

interface UseScratchOptions {
  threshold?: number;
  brushRadius?: number;
  onComplete?: () => void;
}

export function useScratch({
  threshold = 60,
  brushRadius = 10,
  onComplete,
}: UseScratchOptions = {}): UseScratchReturn & { scratchAt: (x: number, y: number) => void } {
  const canvasRef = useRef<HTMLCanvasElement | null>(null);
  const isDrawing = useRef(false);
  const [scratchPercent, setScratchPercent] = useState(0);
  const [isScratched, setIsScratched] = useState(false);
  
  const scratchCount = useRef(0);
  const onCompleteRef = useRef(onComplete);

  useEffect(() => {
    onCompleteRef.current = onComplete;
  }, [onComplete]);

  // Draw the scratch layer on mount
  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext("2d", { willReadFrequently: true });
    if (!ctx) return;

    canvas.width = canvas.offsetWidth || 340;
    canvas.height = canvas.offsetHeight || 360;

    const grad = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
    grad.addColorStop(0, "#4F46E5");
    grad.addColorStop(0.5, "#6366F1");
    grad.addColorStop(1, "#2D1065");
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // Checkerboard pattern
    ctx.fillStyle = "rgba(255,255,255,0.1)";
    for (let i = 0; i < canvas.width; i += 20) {
      for (let j = 0; j < canvas.height; j += 20) {
        if ((i + j) % 40 === 0) ctx.fillRect(i, j, 10, 10);
      }
    }

    // Text
    ctx.fillStyle = "#FFFFFF";
    ctx.font = "bold 16px Georgia, serif";
    ctx.textAlign = "center";
    ctx.fillText("✦ SMASH TO REVEAL ✦", canvas.width / 2, canvas.height / 2 - 10);
    ctx.font = "13px Georgia, serif";
    ctx.fillText("Launch the bird!", canvas.width / 2, canvas.height / 2 + 15);
  }, []);

  const scratchAt = useCallback((x: number, y: number) => {
    if (isScratched) return;
    const canvas = canvasRef.current;
    const ctx = canvas?.getContext("2d");
    if (!canvas || !ctx) return;

    // Scratch away the canvas
    ctx.globalCompositeOperation = "destination-out";
    ctx.beginPath();
    ctx.arc(x, y, brushRadius, 0, Math.PI * 2);
    ctx.fill();

    scratchCount.current += 1;

    // Check percentage frequently
    if (scratchCount.current % 1 === 0) {
      const data = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
      let cleared = 0;
      for (let i = 3; i < data.length; i += 4) {
        if (data[i] === 0) cleared++;
      }
      const pct = Math.round((cleared / (canvas.width * canvas.height)) * 100);
      setScratchPercent(pct);

      if (pct >= threshold && !isScratched) {
        setIsScratched(true);
        setTimeout(() => {
          ctx.clearRect(0, 0, canvas.width, canvas.height);
          onCompleteRef.current?.();
        }, 300);
      }
    }
  }, [isScratched, brushRadius, threshold]);

  const getPos = useCallback((e: any) => {
    const canvas = canvasRef.current;
    if (!canvas) return { x: 0, y: 0 };
    const rect = canvas.getBoundingClientRect();
    const clientX = "touches" in e ? e.touches[0].clientX : e.clientX;
    const clientY = "touches" in e ? e.touches[0].clientY : e.clientY;
    return { x: clientX - rect.left, y: clientY - rect.top };
  }, []);

  const handleMouseDown = useCallback(() => { isDrawing.current = true; }, []);
  const handleMouseUp = useCallback(() => { isDrawing.current = false; }, []);
  const handleMouseMove = useCallback((e: any) => {
    if (!isDrawing.current) return;
    const pos = getPos(e);
    scratchAt(pos.x, pos.y);
  }, [getPos, scratchAt]);

  return {
    canvasRef,
    scratchPercent,
    isScratched,
    handleMouseDown,
    handleMouseUp,
    handleMouseMove,
    handleTouchStart: handleMouseDown,
    handleTouchEnd: handleMouseUp,
    handleTouchMove: handleMouseMove,
    scratchAt,
  };
}