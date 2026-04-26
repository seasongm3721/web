import Link from "next/link";
import { LocaleCode, navItems } from "../lib/site-config";

type Props = {
  locale: LocaleCode;
  companyName: string;
  tagline: string;
};

function localizedHref(locale: LocaleCode, href: string) {
  if (locale === "zh") {
    return href === "/" ? "/zh" : `/zh${href}`;
  }
  return href;
}

export function SiteHeader({ locale, companyName, tagline }: Props) {
  return (
    <header className="site-header">
      <div className="container header-inner">
        <Link href={localizedHref(locale, "/")} className="brand">
          <strong>{companyName}</strong>
          <span>{tagline}</span>
        </Link>
        <nav className="nav" aria-label="Primary navigation">
          {navItems.map((item) => (
            <Link key={item.key} className="nav-link" href={localizedHref(locale, item.href)}>
              {item.label[locale]}
            </Link>
          ))}
        </nav>
        <div className="lang-switch">
          <Link className={`lang-pill ${locale === "en" ? "active" : ""}`} href="/">
            EN
          </Link>
          <Link className={`lang-pill ${locale === "zh" ? "active" : ""}`} href="/zh">
            中文
          </Link>
        </div>
      </div>
    </header>
  );
}

