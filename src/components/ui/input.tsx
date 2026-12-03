import * as React from "react";
import { cn } from "@/lib/utils";

const Input = React.forwardRef<HTMLInputElement, React.InputHTMLAttributes<HTMLInputElement>>(
  ({ className, type, ...props }, ref) => (
    <input
      type={type}
      className={cn(
        "flex h-11 w-full rounded-lg border border-[#ebe9e4] bg-[#faf9f6] px-3.5 py-2 text-sm text-[#1a1d20] placeholder:text-[#5d646a]/70 focus:border-[#ff6b35] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#ff6b35]/10 disabled:cursor-not-allowed disabled:opacity-50 transition-all",
        className
      )}
      ref={ref}
      {...props}
    />
  )
);
Input.displayName = "Input";

export { Input };
