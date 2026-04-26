import Link from "next/link";
import { notFound } from "next/navigation";
import { InquiryForm } from "../../components/InquiryForm";
import { NewsletterPopup } from "../../components/NewsletterPopup";
import { SiteFooter } from "../../components/SiteFooter";
import { SiteHeader } from "../../components/SiteHeader";
import { capabilityCards, routeTitleMap, statBlocks, type LocaleCode } from "../../lib/site-config";
import { getFeaturedProducts, getPageByKey, getPostBySlug, getPosts, getSiteSettings } from "../../lib/wordpress";

type Params = {
  segments?: string[];
};

function parseSegments(segments?: string[]) {
  const list = segments || [];
  let locale: LocaleCode = "en";
  let offset = 0;

  if (list[0] === "zh") {
    locale = "zh";
    offset = 1;
  }

  const route = list.slice(offset);

  if (route.length === 0) {
    return { locale, type: "page" as const, key: "home" };
  }

  if (route[0] === "blog" && route.length === 1) {
    return { locale, type: "blog-index" as const };
  }

  if (route[0] === "blog" && route[1]) {
    return { locale, type: "blog-post" as const, slug: route[1] };
  }

  return { locale, type: "page" as const, key: route[0] };
}

function localizedHref(locale: LocaleCode, href: string) {
  if (locale === "zh") {
    return href === "/" ? "/zh" : `/zh${href}`;
  }
  return href;
}

export async function generateMetadata({ params }: { params: Params }) {
  const parsed = parseSegments(params.segments);

  if (parsed.type === "blog-post") {
    try {
      const post = await getPostBySlug(parsed.slug, parsed.locale);
      return { title: post.title };
    } catch {
      return { title: "iXINGON" };
    }
  }

  const key = parsed.type === "page" ? parsed.key : "blog";
  return { title: routeTitleMap[key as keyof typeof routeTitleMap]?.[parsed.locale]?.title || "iXINGON" };
}

export default async function CatchAllPage({ params }: { params: Params }) {
  const parsed = parseSegments(params.segments);
  const locale = parsed.locale;
  const settings = await getSiteSettings(locale);

  if (parsed.type === "blog-index") {
    const hero = routeTitleMap.blog[locale];
    const posts = await getPosts(locale);

    return (
      <main className="shell">
        <SiteHeader locale={locale} companyName={settings.companyName} tagline={settings.tagline} />
        <section className="hero">
          <div className="container">
            <span className="eyebrow">{hero.eyebrow}</span>
            <h1 className="page-title">{hero.title}</h1>
            <p className="lead">{hero.summary}</p>
          </div>
        </section>
        <section className="section">
          <div className="container posts-grid">
            {posts.map((post) => (
              <article key={post.slug} className="post-card">
                <span className="tag">{new Date(post.publishedAt).toLocaleDateString()}</span>
                <strong>{post.title}</strong>
                <p className="muted">{post.excerpt}</p>
                <Link className="button secondary" href={localizedHref(locale, `/blog/${post.slug}`)}>
                  {locale === "zh" ? "查看文章" : "Read article"}
                </Link>
              </article>
            ))}
          </div>
        </section>
        <SiteFooter locale={locale} settings={settings} />
      </main>
    );
  }

  if (parsed.type === "blog-post") {
    try {
      const post = await getPostBySlug(parsed.slug, locale);
      return (
        <main className="shell">
          <SiteHeader locale={locale} companyName={settings.companyName} tagline={settings.tagline} />
          <section className="hero">
            <div className="container">
              <span className="eyebrow">{locale === "zh" ? "行业文章" : "Article"}</span>
              <h1 className="page-title">{post.title}</h1>
              <p className="lead">{new Date(post.publishedAt).toLocaleDateString()}</p>
            </div>
          </section>
          <section className="section">
            <div className="container rich-content" dangerouslySetInnerHTML={{ __html: post.content || "" }} />
          </section>
          <SiteFooter locale={locale} settings={settings} />
        </main>
      );
    } catch {
      notFound();
    }
  }

  const pageKey = parsed.key;
  const hero = routeTitleMap[pageKey as keyof typeof routeTitleMap]?.[locale];
  if (!hero) {
    notFound();
  }

  try {
    const page = await getPageByKey(pageKey, locale);
    const products = pageKey === "home" ? await getFeaturedProducts(locale) : [];
    const posts = pageKey === "home" ? await getPosts(locale) : [];
    const contactPage = pageKey === "contact-us";

    return (
      <main className="shell">
        <SiteHeader locale={locale} companyName={settings.companyName} tagline={settings.tagline} />
        <section className="hero">
          <div className="container hero-grid">
            <div>
              <span className="eyebrow">{hero.eyebrow}</span>
              <h1>{hero.title}</h1>
              <p className="lead">{hero.summary}</p>
              <div className="actions">
                <Link className="button primary" href={localizedHref(locale, "/contact-us")}>
                  {locale === "zh" ? "立即咨询" : "Start inquiry"}
                </Link>
                <Link className="button secondary" href="/cms/wp-admin/">
                  CMS
                </Link>
              </div>
            </div>
            <aside className="hero-side">
              <div className="stats-grid">
                {statBlocks[locale].map((item) => (
                  <div key={item.label} className="metric">
                    <strong>{item.value}</strong>
                    <span>{item.label}</span>
                  </div>
                ))}
              </div>
            </aside>
          </div>
        </section>

        <section className="section">
          <div className="container rich-content" dangerouslySetInnerHTML={{ __html: page.content }} />
        </section>

        {pageKey === "home" ? (
          <>
            <section className="section">
              <div className="container">
                <div className="section-head">
                  <div>
                    <span className="eyebrow">{locale === "zh" ? "核心能力" : "Core capability"}</span>
                    <h2 className="section-title">
                      {locale === "zh" ? "兼顾制造硬实力与转化体验。" : "Built for both manufacturing credibility and conversion."}
                    </h2>
                  </div>
                </div>
                <div className="cards-grid">
                  {capabilityCards[locale].map((card) => (
                    <article key={card.title} className="card">
                      <strong>{card.title}</strong>
                      <p className="muted">{card.body}</p>
                    </article>
                  ))}
                </div>
              </div>
            </section>

            <section className="section">
              <div className="container">
                <div className="section-head">
                  <div>
                    <span className="eyebrow">{locale === "zh" ? "重点产品" : "Featured products"}</span>
                    <h2 className="section-title">
                      {locale === "zh" ? "支持样品下单与进一步产品扩展。" : "Ready for sample orders and future catalog expansion."}
                    </h2>
                  </div>
                </div>
                <div className="products-grid">
                  {products.map((product) => (
                    <article key={product.name} className="product-card">
                      <span className="tag">{product.category}</span>
                      <strong>{product.name}</strong>
                      <p className="muted">{product.summary}</p>
                      {product.price ? <p>{product.price}</p> : null}
                      <Link href={localizedHref(locale, product.href)} className="button secondary">
                        {locale === "zh" ? "查看产品" : "View product"}
                      </Link>
                    </article>
                  ))}
                </div>
              </div>
            </section>

            <section className="section">
              <div className="container">
                <div className="section-head">
                  <div>
                    <span className="eyebrow">{locale === "zh" ? "最新内容" : "Latest insights"}</span>
                    <h2 className="section-title">
                      {locale === "zh" ? "用内容建立行业信任。" : "Use content to reinforce industrial expertise."}
                    </h2>
                  </div>
                </div>
                <div className="posts-grid">
                  {posts.slice(0, 3).map((post) => (
                    <article key={post.slug} className="post-card">
                      <span className="tag">{new Date(post.publishedAt).toLocaleDateString()}</span>
                      <strong>{post.title}</strong>
                      <p className="muted">{post.excerpt}</p>
                      <Link className="button secondary" href={localizedHref(locale, `/blog/${post.slug}`)}>
                        {locale === "zh" ? "阅读文章" : "Read article"}
                      </Link>
                    </article>
                  ))}
                </div>
              </div>
            </section>
          </>
        ) : null}

        {contactPage ? (
          <section className="section">
            <div className="container contact-grid">
              <InquiryForm locale={locale} />
              <div className="rich-content">
                <h3>{locale === "zh" ? "联系信息" : "Contact details"}</h3>
                <p>{settings.address}</p>
                <p>{settings.email}</p>
                <p>{settings.phone}</p>
                <p>{settings.whatsapp}</p>
                <div dangerouslySetInnerHTML={{ __html: settings.mapEmbed }} />
              </div>
            </div>
          </section>
        ) : null}

        <SiteFooter locale={locale} settings={settings} />
        <NewsletterPopup locale={locale} />
      </main>
    );
  } catch {
    notFound();
  }
}
