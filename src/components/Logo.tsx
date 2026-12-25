import React from 'react';

interface LogoProps {
  className?: string;
  size?: 'sm' | 'md' | 'lg';
}

export const Logo: React.FC<LogoProps> = ({ className = '' }) => {
  return (
    <div className={`inline-flex items-center justify-center bg-white px-3.5 py-1.5 rounded-lg shadow-md border border-slate-300 select-none shrink-0 w-auto max-w-[240px] ${className}`}>
      <img
        src="/assets/aistudio/Reliable_Research_Services_Logo_750c8682.png"
        alt="Reliable Research Services - Research with Reliability"
        className="h-10 sm:h-12 w-auto object-contain block"
      />
    </div>
  );
};
