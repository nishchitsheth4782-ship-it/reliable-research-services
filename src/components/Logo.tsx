import React from 'react';

interface LogoProps {
  className?: string;
  size?: 'sm' | 'md' | 'lg';
}

export const Logo: React.FC<LogoProps> = ({ className = '', size = 'sm' }) => {
  const heights = {
    sm: 'h-8 sm:h-10',
    md: 'h-10 sm:h-12',
    lg: 'h-12 sm:h-15',
  }[size || 'sm'];

  return (
    <div className={`inline-flex items-center justify-center bg-white px-3 py-1.5 rounded-lg shadow-md border border-slate-300 select-none shrink-0 ${className}`}>
      <img
        src="/assets/aistudio/Analysis_output_1_e49dbe3b.png"
        alt="Reliable Research Services - Research with Reliability"
        className={`${heights} w-auto object-contain block`}
      />
    </div>
  );
};
