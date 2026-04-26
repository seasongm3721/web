"use client";

import type { FormEvent } from "react";
import { useState } from "react";
import { LocaleCode } from "../lib/site-config";
import { getPublicEndpoint } from "../lib/wordpress";

type Props = {
  locale: LocaleCode;
};

export function InquiryForm({ locale }: Props) {
  const [status, setStatus] = useState<"idle" | "success" | "error">("idle");

  const copy =
    locale === "zh"
      ? {
          title: "提交询盘",
          name: "姓名",
          email: "邮箱",
          company: "公司",
          country: "国家/地区",
          detail: "需求描述",
          submit: "发送需求",
          success: "询盘已提交，我们会尽快联系您。",
          error: "提交失败，请稍后重试。"
        }
      : {
          title: "Start an inquiry",
          name: "Name",
          email: "Email",
          company: "Company",
          country: "Country",
          detail: "Project details",
          submit: "Send inquiry",
          success: "Inquiry submitted. We will contact you shortly.",
          error: "Submission failed. Please try again later."
        };

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const formData = new FormData(event.currentTarget);
    const response = await fetch(getPublicEndpoint("/inquiry"), {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(Object.fromEntries(formData.entries()))
    }).catch(() => null);

    setStatus(response?.ok ? "success" : "error");
  }

  return (
    <div className="form-shell">
      <h3>{copy.title}</h3>
      <form onSubmit={handleSubmit}>
        <div className="field">
          <label htmlFor="name">{copy.name}</label>
          <input id="name" name="name" required />
        </div>
        <div className="field">
          <label htmlFor="email">{copy.email}</label>
          <input id="email" name="email" type="email" required />
        </div>
        <div className="field">
          <label htmlFor="company">{copy.company}</label>
          <input id="company" name="company" />
        </div>
        <div className="field">
          <label htmlFor="country">{copy.country}</label>
          <input id="country" name="country" />
        </div>
        <div className="field">
          <label htmlFor="detail">{copy.detail}</label>
          <textarea id="detail" name="detail" required />
        </div>
        <input type="hidden" name="locale" value={locale} />
        <button className="button primary" type="submit">
          {copy.submit}
        </button>
        {status === "success" ? <p className="flash success">{copy.success}</p> : null}
        {status === "error" ? <p className="flash error">{copy.error}</p> : null}
      </form>
    </div>
  );
}
