export type LocaleCode = "en" | "zh";

export const navItems = [
  { key: "about", href: "/about-us", label: { en: "About", zh: "关于我们" } },
  { key: "extrusions", href: "/industrial-extrusions", label: { en: "Extrusions", zh: "工业型材" } },
  { key: "solutions", href: "/specialized-solutions", label: { en: "Solutions", zh: "定制方案" } },
  { key: "stage", href: "/stage-exhibition-systems", label: { en: "Stage Systems", zh: "舞台与展览" } },
  { key: "safety", href: "/safety-access-equipment", label: { en: "Safety", zh: "安全与登高" } },
  { key: "oem", href: "/oem-odm-service", label: { en: "OEM/ODM", zh: "OEM/ODM 服务" } },
  { key: "blog", href: "/blog", label: { en: "Blog", zh: "博客" } },
  { key: "contact", href: "/contact-us", label: { en: "Contact", zh: "联系我们" } }
] as const;

export const routeTitleMap = {
  home: {
    en: {
      eyebrow: "Industrial High-Tech",
      title: "Precision aluminum systems for global manufacturing programs.",
      summary:
        "A headless corporate platform for industrial extrusions, custom infrastructure solutions, stage trusses, and professional access equipment."
    },
    zh: {
      eyebrow: "工业科技美学",
      title: "面向全球制造项目的精密铝合金系统解决方案。",
      summary: "以前后端分离架构展示工业型材、基础设施定制、舞台桁架与专业登高设备。"
    }
  },
  "about-us": {
    en: {
      eyebrow: "Company",
      title: "Engineering discipline, export readiness, and factory-direct execution.",
      summary: "Position the brand with manufacturing depth, OEM/ODM capability, and global delivery confidence."
    },
    zh: {
      eyebrow: "企业实力",
      title: "工程化制造、外贸交付与工厂直供能力。",
      summary: "突出企业背景、OEM/ODM 协同能力与全球交付信心。"
    }
  },
  "industrial-extrusions": {
    en: {
      eyebrow: "Product Line",
      title: "Industrial aluminum extrusion for aerospace, automotive, and modular systems.",
      summary: "Showcase precision profiles, alloy options, machining support, and sector-specific applications."
    },
    zh: {
      eyebrow: "产品线",
      title: "覆盖航空、汽车与模块化系统的工业铝型材。",
      summary: "展示高精度型材、合金能力、深加工支持与行业应用。"
    }
  },
  "specialized-solutions": {
    en: {
      eyebrow: "Custom Projects",
      title: "Bridge, tunnel, and infrastructure programs with custom engineering support.",
      summary: "Speak to complex project delivery, structural confidence, and coordinated manufacturing."
    },
    zh: {
      eyebrow: "定制工程",
      title: "服务桥梁、隧道与基础设施项目的定制化工程支持。",
      summary: "强调复杂项目交付、结构可靠性与制造协同。"
    }
  },
  "stage-exhibition-systems": {
    en: {
      eyebrow: "Events",
      title: "Stage truss and modular exhibition systems built for fast deployment.",
      summary: "Present lightweight strength, repeatable assembly, and clean visual execution."
    },
    zh: {
      eyebrow: "展演系统",
      title: "面向快速搭建的舞台桁架与模块化展览系统。",
      summary: "呈现轻量高强、可重复装配与整洁结构表现。"
    }
  },
  "safety-access-equipment": {
    en: {
      eyebrow: "Access & Safety",
      title: "Professional ladders and scaffolding systems engineered for demanding environments.",
      summary: "Frame the category around safety, repeatability, and industrial durability."
    },
    zh: {
      eyebrow: "安全设备",
      title: "面向高标准作业环境的专业铝梯与脚手架系统。",
      summary: "围绕安全性、稳定性与工业耐久性展开表达。"
    }
  },
  "oem-odm-service": {
    en: {
      eyebrow: "OEM / ODM",
      title: "From design brief to shipment: a structured custom manufacturing workflow.",
      summary: "Clarify response speed, design-for-manufacture, prototyping, and batch delivery."
    },
    zh: {
      eyebrow: "定制服务",
      title: "从需求沟通到批量交付的结构化 OEM / ODM 制造流程。",
      summary: "清晰表达响应速度、可制造性设计、打样与量产能力。"
    }
  },
  blog: {
    en: {
      eyebrow: "Insights",
      title: "Industry articles, case studies, and manufacturing perspectives.",
      summary: "Use the newsroom to build authority around aluminum systems, projects, and process know-how."
    },
    zh: {
      eyebrow: "行业洞察",
      title: "围绕铝合金系统、项目案例与制造方法的内容栏目。",
      summary: "通过博客与案例增强品牌专业度与搜索覆盖。"
    }
  },
  "contact-us": {
    en: {
      eyebrow: "Contact",
      title: "Start your inquiry, sample order, or OEM/ODM discussion.",
      summary: "Turn technical interest into qualified leads with a clear and fast contact workflow."
    },
    zh: {
      eyebrow: "联系我们",
      title: "发起询盘、样品需求或 OEM/ODM 定制沟通。",
      summary: "通过清晰高效的联系流程，将技术兴趣转化为高质量线索。"
    }
  }
} as const;

export const statBlocks = {
  en: [
    { value: "20+", label: "Years of aluminum fabrication experience" },
    { value: "5", label: "Featured product families ready for sample orders" },
    { value: "48h", label: "Typical response window for project inquiries" },
    { value: "Global", label: "Cross-border support for industrial programs" }
  ],
  zh: [
    { value: "20+", label: "铝合金制造经验年限" },
    { value: "5", label: "可支持样品下单的重点产品线" },
    { value: "48h", label: "项目询盘典型响应时间" },
    { value: "Global", label: "面向国际项目的交付支持" }
  ]
} as const;

export const capabilityCards = {
  en: [
    { title: "Engineering Precision", body: "Tight tolerances, repeatable processes, and fabrication readiness for demanding sectors." },
    { title: "Factory-Direct Supply", body: "Shorter communication loops and better cost control across prototyping and production." },
    { title: "Conversion-Focused Experience", body: "Every page is designed to move visitors toward inquiry, sample order, or catalog capture." }
  ],
  zh: [
    { title: "工程级精度", body: "以高精度公差、稳定工艺与深加工能力服务高要求行业。" },
    { title: "工厂直供", body: "缩短沟通链路，在打样与量产阶段实现更好成本控制。" },
    { title: "以转化为导向", body: "让每个页面都服务于询盘、样品订单或目录留资。" }
  ]
} as const;

