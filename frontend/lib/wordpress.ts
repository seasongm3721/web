const publicApiBase = process.env.NEXT_PUBLIC_API_BASE || "/wp-json/ixg/v1";
const internalApiBase = process.env.WORDPRESS_INTERNAL_API_BASE || "http://backend/wp-json/ixg/v1";

export type SiteSettings = {
  companyName: string;
  tagline: string;
  email: string;
  phone: string;
  whatsapp: string;
  address: string;
  linkedin: string;
  youtube: string;
  instagram: string;
  mapEmbed: string;
};

export type CmsPage = {
  title: string;
  excerpt: string;
  content: string;
};

export type CmsPost = {
  title: string;
  slug: string;
  excerpt: string;
  content?: string;
  publishedAt: string;
};

export type FeaturedProduct = {
  name: string;
  category: string;
  summary: string;
  price?: string;
  href: string;
};

async function request<T>(path: string): Promise<T> {
  const response = await fetch(`${internalApiBase}${path}`, {
    next: { revalidate: 60 }
  });

  if (!response.ok) {
    throw new Error(`Request failed: ${response.status}`);
  }

  return response.json() as Promise<T>;
}

export function getPublicEndpoint(path: string): string {
  return `${publicApiBase}${path}`;
}

export function getSiteSettings(locale: string) {
  return request<SiteSettings>(`/site?locale=${locale}`);
}

export function getPageByKey(pageKey: string, locale: string) {
  return request<CmsPage>(`/pages/${pageKey}?locale=${locale}`);
}

export function getPosts(locale: string) {
  return request<CmsPost[]>(`/posts?locale=${locale}`);
}

export function getPostBySlug(slug: string, locale: string) {
  return request<CmsPost>(`/posts/${slug}?locale=${locale}`);
}

export function getFeaturedProducts(locale: string) {
  return request<FeaturedProduct[]>(`/featured-products?locale=${locale}`);
}
