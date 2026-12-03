import * as React from "react";
import { cn } from "@/lib/utils";

const Textarea = React.forwardRef<
  HTMLTextAreaElement,
  React.TextareaHTMLAttributes<HTMLTextAreaElement>
>(({ className, ...props }, ref) => (
  <textarea
    className={cn(
      "flex min-h-[100px] w-full rounded-lg border border-[#ebe9e4] bg-[#faf9f6] px-3.5 py-2.5 text-sm text-[#1a1d20] placeholder:text-[#5d646a]/70 focus:border-[#ff6b35] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#ff6b35]/10 disabled:cursor-not-allowed disabled:opacity-50 transition-all",
      className
    )}
    ref={ref}
    {...props}
  />
));
Textarea.displayName = "Textarea";

export { Textarea };
