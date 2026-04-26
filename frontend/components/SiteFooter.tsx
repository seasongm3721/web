import type { LocaleCode } from "../lib/site-config";
import type { SiteSettings } from "../lib/wordpress";

type Props = {
  locale: LocaleCode;
  settings: SiteSettings;
};

export function SiteFooter({ locale, settings }: Props) {
  const copy =
    locale === "zh"
      ? {
          note: "前后端分离企业站，适合官网展示、询盘转化与内容运营。",
          contact: "联系信息",
          social: "社交媒体",
          rights: "版权所有"
        }
      : {
          note: "A headless industrial website for brand credibility, lead generation, and content operations.",
          contact: "Contact",
          social: "Social",
          rights: "All rights reserved"
        };

  return (
    <footer className="site-footer">
      <div className="container">
        <div className="footer-top">
          <div className="brand">
            <strong>{settings.companyName}</strong>
            <span>{copy.note}</span>
          </div>
        </div>
        <div className="footer-grid">
          <div className="footer-card">
            <h3>{copy.contact}</h3>
            <p>{settings.address}</p>
            <p>{settings.email}</p>
            <p>{settings.phone}</p>
            <p>{settings.whatsapp}</p>
          </div>
          <div className="footer-card">
            <h3>{copy.social}</h3>
            <p>
              <a href={settings.linkedin} target="_blank" rel="noreferrer">
                LinkedIn
              </a>
            </p>
            <p>
              <a href={settings.youtube} target="_blank" rel="noreferrer">
                YouTube
              </a>
            </p>
            <p>
              <a href={settings.instagram} target="_blank" rel="noreferrer">
                Instagram
              </a>
            </p>
          </div>
        </div>
        <div className="footer-legal">
          <span>
            © {new Date().getFullYear()} {settings.companyName}. {copy.rights}.
          </span>
          <span>/cms/wp-admin</span>
        </div>
      </div>
    </footer>
  );
}

