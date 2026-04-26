"use client";

import type { FormEvent } from "react";
import { useEffect, useState } from "react";
import { LocaleCode } from "../lib/site-config";
import { getPublicEndpoint } from "../lib/wordpress";

type Props = {
  locale: LocaleCode;
};

export function NewsletterPopup({ locale }: Props) {
  const [open, setOpen] = useState(false);
  const [status, setStatus] = useState<"idle" | "success" | "error">("idle");

  const copy =
    locale === "zh"
      ? {
          title: "获取目录与更新",
          body: "订阅后即可接收产品目录、案例和行业动态。",
          email: "邮箱",
          submit: "订阅",
          success: "订阅成功。",
          error: "订阅失败，请稍后重试。"
        }
      : {
          title: "Get catalogs and updates",
          body: "Subscribe for product catalogs, case studies, and industrial updates.",
          email: "Email",
          submit: "Subscribe",
          success: "Subscription saved.",
          error: "Subscription failed. Please try again later."
        };

  useEffect(() => {
    const hidden = window.sessionStorage.getItem("ixg-popup-dismissed");
    if (!hidden) {
      const timer = window.setTimeout(() => setOpen(true), 3000);
      return () => window.clearTimeout(timer);
    }
    return undefined;
  }, []);

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const formData = new FormData(event.currentTarget);
    const response = await fetch(getPublicEndpoint("/newsletter"), {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(Object.fromEntries(formData.entries()))
    }).catch(() => null);

    setStatus(response?.ok ? "success" : "error");
  }

  if (!open) {
    return null;
  }

  return (
    <aside className="popup panel">
      <div className="form-shell">
        <button
          className="popup-close"
          type="button"
          onClick={() => {
            setOpen(false);
            window.sessionStorage.setItem("ixg-popup-dismissed", "1");
          }}
        >
          ×
        </button>
        <h3>{copy.title}</h3>
        <p className="muted">{copy.body}</p>
        <form onSubmit={handleSubmit}>
          <div className="field">
            <label htmlFor="newsletter-email">{copy.email}</label>
            <input id="newsletter-email" name="email" type="email" required />
          </div>
          <input type="hidden" name="locale" value={locale} />
          <button className="button primary" type="submit">
            {copy.submit}
          </button>
          {status === "success" ? <p className="flash success">{copy.success}</p> : null}
          {status === "error" ? <p className="flash error">{copy.error}</p> : null}
        </form>
      </div>
    </aside>
  );
}
