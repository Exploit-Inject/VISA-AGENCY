import React from "react";
import Link from "next/link";
import { PromoAdDoc } from "@/lib/data";
import { resolveAssetPath } from "@/lib/utils";

export default function PromoSection({
  ads,
  id,
  className = "",
}: {
  ads: PromoAdDoc[];
  id: string;
  className?: string;
}) {
  if (!ads || ads.length === 0) return null;

  return (
    <section id={id} className={`section-padding ${className}`}>
      <div className="max-w-7xl mx-auto px-4 sm:px-6">
        <div className="flex flex-col gap-8 lg:gap-12">
          {ads.map((ad) => {
            const mediaSrc = resolveAssetPath(ad.media_path);
            const hasText = Boolean(ad.title || ad.description || ad.button_text);
            const btnHref = ad.button_url
              ? ad.button_url.startsWith("http") || ad.button_url.startsWith("/")
                ? ad.button_url
                : `/${ad.button_url}`
              : "#";

            return (
              <div key={ad._id} className="w-full">
                {ad.layout === "full_width" ? (
                  mediaSrc ? (
                    hasText ? (
                      <div className="relative rounded-2xl overflow-hidden shadow-sm bg-slate-900 min-h-[260px] sm:min-h-[340px] lg:min-h-[420px] flex items-center justify-center">
                        {ad.media_type === "video" ? (
                          <video
                            autoPlay
                            loop
                            muted
                            playsInline
                            className="absolute inset-0 w-full h-full object-cover"
                          >
                            <source src={mediaSrc} type="video/mp4" />
                          </video>
                        ) : (
                          <img
                            src={mediaSrc}
                            alt={ad.title || "Promo"}
                            className="absolute inset-0 w-full h-full object-cover"
                          />
                        )}
                        <div className="absolute inset-0 bg-black/50 z-[2]" />
                        <div className="relative z-[3] text-center text-white px-4 sm:px-8 py-10 sm:py-14 max-w-3xl mx-auto">
                          {ad.title && (
                            <h3 className="font-bold text-2xl sm:text-3xl lg:text-4xl mb-3 text-white leading-tight">
                              {ad.title}
                            </h3>
                          )}
                          {ad.description && (
                            <p className="text-sm sm:text-base lg:text-lg mb-5 text-white/90 leading-relaxed whitespace-pre-line">
                              {ad.description}
                            </p>
                          )}
                          {ad.button_text && ad.button_url && (
                            <Link
                              href={btnHref}
                              className="btn-primary-custom px-5 py-2.5 text-white inline-block"
                            >
                              {ad.button_text}
                            </Link>
                          )}
                        </div>
                      </div>
                    ) : (
                      <div className="relative rounded-2xl overflow-hidden shadow-sm bg-slate-50">
                        {ad.media_type === "video" ? (
                          <video
                            autoPlay
                            loop
                            muted
                            playsInline
                            className="w-full max-h-[300px] sm:max-h-[400px] lg:max-h-[450px] object-contain block bg-black"
                          >
                            <source src={mediaSrc} type="video/mp4" />
                          </video>
                        ) : (
                          <img
                            src={mediaSrc}
                            alt={ad.title || "Promo"}
                            className="w-full max-h-[300px] sm:max-h-[400px] lg:max-h-[450px] object-contain mx-auto block"
                          />
                        )}
                      </div>
                    )
                  ) : (
                    <div className="p-6 sm:p-8 lg:p-12 rounded-2xl shadow-sm text-center bg-white border border-gray-200">
                      {ad.title && (
                        <h3 className="font-bold text-2xl sm:text-3xl lg:text-4xl mb-3 text-[#1a1d20]">
                          {ad.title}
                        </h3>
                      )}
                      {ad.description && (
                        <p className="text-sm sm:text-base lg:text-lg mb-5 text-[#5d646a] leading-relaxed max-w-3xl mx-auto whitespace-pre-line">
                          {ad.description}
                        </p>
                      )}
                      {ad.button_text && ad.button_url && (
                        <Link
                          href={btnHref}
                          className="btn-primary-custom px-5 py-2.5 text-white inline-block"
                        >
                          {ad.button_text}
                        </Link>
                      )}
                    </div>
                  )
                ) : (
                  <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-12 items-center">
                    <div className={ad.layout === "text_left" ? "lg:order-2" : ""}>
                      {mediaSrc && (
                        <div className="rounded-2xl overflow-hidden shadow-sm bg-slate-50">
                          {ad.media_type === "video" ? (
                            <video
                              controls
                              autoPlay
                              loop
                              muted
                              playsInline
                              className="w-full max-h-[280px] sm:max-h-[380px] lg:max-h-[450px] object-contain bg-black block"
                            >
                              <source src={mediaSrc} type="video/mp4" />
                            </video>
                          ) : (
                            <img
                              src={mediaSrc}
                              alt={ad.title || "Promo"}
                              className="w-full max-h-[280px] sm:max-h-[380px] lg:max-h-[450px] object-contain mx-auto block"
                            />
                          )}
                        </div>
                      )}
                    </div>
                    <div className={ad.layout === "text_left" ? "lg:order-1" : ""}>
                      {ad.title && (
                        <h3 className="font-bold text-xl sm:text-2xl lg:text-3xl mb-3 text-[#1a1d20]">
                          {ad.title}
                        </h3>
                      )}
                      {ad.description && (
                        <p className="text-[#5d646a] text-sm sm:text-base leading-relaxed mb-5 whitespace-pre-line">
                          {ad.description}
                        </p>
                      )}
                      {ad.button_text && ad.button_url && (
                        <Link
                          href={btnHref}
                          className="btn-primary-custom px-5 py-2.5 text-white inline-block"
                        >
                          {ad.button_text}
                        </Link>
                      )}
                    </div>
                  </div>
                )}
              </div>
            );
          })}
        </div>
      </div>
    </section>
  );
}
