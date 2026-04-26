<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ixg_seed_pages() {
	return array(
		'en' => array(
			'home' => array(
				'title'   => 'Home',
				'excerpt' => 'Industrial aluminum systems and OEM/ODM manufacturing.',
				'content' => '
					<h2>Industrial strength meets tech aesthetic.</h2>
					<p>iXINGON is positioned as a precision-focused manufacturing partner for industrial extrusions, infrastructure systems, stage structures, and professional access equipment. The site is designed to convert technical visitors into qualified inquiries, sample orders, and long-term OEM/ODM conversations.</p>
					<h3>What this platform is built to do</h3>
					<ul>
						<li>Show the breadth of the aluminum product portfolio without becoming a generic catalog dump.</li>
						<li>Turn product interest into contact submissions and sample-order intent.</li>
						<li>Give the sales team a manageable backend for pages, products, posts, and incoming leads.</li>
					</ul>
				',
			),
			'about-us' => array(
				'title'   => 'About Us',
				'excerpt' => 'Company history, production capability, and export execution.',
				'content' => '
					<h2>Built around manufacturing discipline.</h2>
					<p>Use this page to explain the company background, core production strengths, international shipping experience, and the practical value of a factory-direct supply model.</p>
					<h3>Recommended modules</h3>
					<ul>
						<li>Company history and positioning</li>
						<li>Production lines and quality control workflow</li>
						<li>OEM/ODM collaboration experience</li>
						<li>Export footprint and key service markets</li>
					</ul>
				',
			),
			'industrial-extrusions' => array(
				'title'   => 'Industrial Extrusions',
				'excerpt' => 'Profiles for aerospace, automotive, and modular systems.',
				'content' => '
					<h2>High-precision extrusion for demanding sectors.</h2>
					<p>Organize this section around alloy capability, profile complexity, machining support, and how the products perform in aerospace, automotive, and modular industrial environments.</p>
					<h3>Suggested content blocks</h3>
					<ul>
						<li>Profile families and alloy options</li>
						<li>Tolerance and machining capability</li>
						<li>Typical application scenarios</li>
						<li>Sample ordering and custom inquiry CTA</li>
					</ul>
				',
			),
			'specialized-solutions' => array(
				'title'   => 'Specialized Solutions',
				'excerpt' => 'Bridge, tunnel, and infrastructure customization.',
				'content' => '
					<h2>Infrastructure-oriented custom engineering.</h2>
					<p>This page should explain how iXINGON supports complex public works and industrial infrastructure projects with custom aluminum assemblies, fabrication logic, and project coordination.</p>
					<h3>Recommended proof points</h3>
					<ul>
						<li>Structural use cases for bridges and tunnels</li>
						<li>Customization workflow and engineering collaboration</li>
						<li>Material consistency and project delivery control</li>
					</ul>
				',
			),
			'stage-exhibition-systems' => array(
				'title'   => 'Stage & Exhibition Systems',
				'excerpt' => 'Trusses and modular structures for events and exhibitions.',
				'content' => '
					<h2>Lightweight structure with rapid deployment logic.</h2>
					<p>Position this category for event contractors, exhibition builders, and stage-system buyers who need modularity, repeatability, and visual cleanliness.</p>
					<h3>Recommended modules</h3>
					<ul>
						<li>Truss systems and accessories</li>
						<li>Modular booth structures</li>
						<li>Assembly speed and transport efficiency</li>
					</ul>
				',
			),
			'safety-access-equipment' => array(
				'title'   => 'Safety & Access Equipment',
				'excerpt' => 'Professional ladders and scaffolding systems.',
				'content' => '
					<h2>Industrial access products with safety-first communication.</h2>
					<p>Use this page to highlight platform ladders, extension ladders, scaffolding, and the consistency needed for industrial procurement and repeat orders.</p>
					<h3>Content direction</h3>
					<ul>
						<li>Product categories and use scenarios</li>
						<li>Strength-to-weight benefits of aluminum</li>
						<li>Safety features and inspection readiness</li>
					</ul>
				',
			),
			'oem-odm-service' => array(
				'title'   => 'OEM / ODM Service',
				'excerpt' => 'From concept briefing to mass production.',
				'content' => '
					<h2>A structured path from brief to batch delivery.</h2>
					<p>Explain the response rhythm for inquiries, design-for-manufacture feedback, prototyping, validation, and production handoff.</p>
					<h3>Suggested workflow</h3>
					<ol>
						<li>Requirement intake and feasibility review</li>
						<li>Drawing refinement and material planning</li>
						<li>Prototype or sample development</li>
						<li>Mass production, QC, and shipment</li>
					</ol>
				',
			),
			'contact-us' => array(
				'title'   => 'Contact Us',
				'excerpt' => 'Inquiry, project discussion, and sample request.',
				'content' => '
					<h2>Start the conversation.</h2>
					<p>Use this page to route visitors toward technical inquiry, OEM/ODM discussion, and sample-order coordination. The headless frontend will render the live inquiry form beside this content.</p>
					<h3>Recommended CTA language</h3>
					<ul>
						<li>Request a quotation</li>
						<li>Start a custom manufacturing discussion</li>
						<li>Ask for product samples or technical documentation</li>
					</ul>
				',
			),
		),
		'zh' => array(
			'home' => array(
				'title'   => '首页',
				'excerpt' => '工业铝合金系统与 OEM/ODM 制造平台。',
				'content' => '
					<h2>工业强度与科技美学并存。</h2>
					<p>iXINGON 的品牌表达围绕精密制造、工程能力与国际交付展开，面向工业型材、基础设施系统、舞台结构与专业登高设备等业务线。</p>
					<h3>网站目标</h3>
					<ul>
						<li>展示产品线和制造能力，而不是做成传统工厂站。</li>
						<li>把访问者转化为询盘、样品需求与长期合作意向。</li>
						<li>给销售与运营团队一个可管理页面、文章、产品与线索的后台。</li>
					</ul>
				',
			),
			'about-us' => array(
				'title'   => '关于我们',
				'excerpt' => '企业背景、生产能力与国际交付经验。',
				'content' => '
					<h2>以制造纪律构建品牌信任。</h2>
					<p>本页适合介绍企业发展背景、核心生产能力、外贸交付经验，以及工厂直供模式对客户的实际价值。</p>
					<h3>建议内容模块</h3>
					<ul>
						<li>公司历史与品牌定位</li>
						<li>产线能力与质量控制流程</li>
						<li>OEM/ODM 协作经验</li>
						<li>服务市场与出口覆盖</li>
					</ul>
				',
			),
			'industrial-extrusions' => array(
				'title'   => '工业型材',
				'excerpt' => '覆盖航空、汽车与模块化系统的工业型材。',
				'content' => '
					<h2>服务高要求行业的高精度挤压型材。</h2>
					<p>建议围绕合金能力、型材复杂度、深加工支持以及在航空、汽车和模块化场景中的应用来组织内容。</p>
					<h3>建议内容块</h3>
					<ul>
						<li>型材系列与合金选择</li>
						<li>公差与加工能力</li>
						<li>典型应用场景</li>
						<li>样品下单与定制咨询入口</li>
					</ul>
				',
			),
			'specialized-solutions' => array(
				'title'   => '定制方案',
				'excerpt' => '桥梁、隧道与基础设施定制能力。',
				'content' => '
					<h2>面向基础设施项目的定制化工程支持。</h2>
					<p>本页适合阐述复杂公共工程和工业基础设施项目中的铝合金部件、结构配套与项目协作能力。</p>
				',
			),
			'stage-exhibition-systems' => array(
				'title'   => '舞台与展览系统',
				'excerpt' => '舞台桁架与模块化展位结构。',
				'content' => '
					<h2>兼顾轻量化与快速搭建的结构系统。</h2>
					<p>该页面适合面向展览搭建商、活动执行方和舞台设备采购群体，突出模块化、重复利用与视觉整洁度。</p>
				',
			),
			'safety-access-equipment' => array(
				'title'   => '安全与登高设备',
				'excerpt' => '专业铝梯与脚手架系统。',
				'content' => '
					<h2>以安全为核心的工业登高产品表达。</h2>
					<p>建议重点展示平台梯、伸缩梯、脚手架等产品，以及铝合金在工业采购和复购中的稳定优势。</p>
				',
			),
			'oem-odm-service' => array(
				'title'   => 'OEM / ODM 服务',
				'excerpt' => '从需求沟通到量产交付。',
				'content' => '
					<h2>从方案到量产的结构化流程。</h2>
					<p>建议清晰说明询盘响应节奏、可制造性评估、打样验证和量产交付流程。</p>
					<ol>
						<li>需求接收与可行性评估</li>
						<li>图纸优化与材料规划</li>
						<li>样品开发与确认</li>
						<li>批量生产、质检与出货</li>
					</ol>
				',
			),
			'contact-us' => array(
				'title'   => '联系我们',
				'excerpt' => '询盘、项目沟通与样品需求。',
				'content' => '
					<h2>开始沟通。</h2>
					<p>本页适合将访客引导到技术询盘、定制项目讨论和样品需求。前端会在本页旁侧渲染实时询盘表单。</p>
				',
			),
		),
	);
}

function ixg_seed_posts() {
	return array(
		'en' => array(
			array(
				'slug'    => 'how-to-evaluate-industrial-aluminum-suppliers',
				'title'   => 'How to Evaluate Industrial Aluminum Suppliers for Long-Term Programs',
				'excerpt' => 'A practical framework for assessing process control, communication speed, and fabrication readiness.',
				'content' => '<p>Industrial buyers often evaluate suppliers on unit cost alone, but long-term program success usually depends on process repeatability, engineering feedback quality, and response speed.</p><h2>Key checkpoints</h2><ul><li>Tolerance control and inspection discipline</li><li>Machining and secondary-process coordination</li><li>Project communication rhythm</li><li>Cross-border shipping readiness</li></ul>',
			),
			array(
				'slug'    => 'sample-orders-for-custom-aluminum-components',
				'title'   => 'Why Sample Orders Matter Before Scaling Custom Aluminum Components',
				'excerpt' => 'Sample-order workflows reduce risk before full OEM or ODM production.',
				'content' => '<p>Sample orders help validate dimensions, finish, packaging, and buyer expectations before a larger production commitment. They also reduce friction between sourcing, engineering, and manufacturing teams.</p>',
			),
		),
		'zh' => array(
			array(
				'slug'    => 'ru-he-ping-gu-gong-ye-lv-xing-cai-gong-ying-shang',
				'title'   => '如何评估长期合作的工业铝型材供应商',
				'excerpt' => '从工艺控制、沟通效率与深加工配合能力三个维度建立判断框架。',
				'content' => '<p>对于工业采购而言，单纯比较价格往往不足以支撑长期项目成功。更重要的是过程稳定性、工程反馈质量和跨部门协同效率。</p><h2>建议检查项</h2><ul><li>公差与检验流程</li><li>深加工与二次工艺协同</li><li>项目沟通响应速度</li><li>跨境交付准备度</li></ul>',
			),
			array(
				'slug'    => 'ding-zhi-lv-jian-yang-pin-dan-de-jie-zhi',
				'title'   => '为什么定制铝件在量产前需要先做样品单',
				'excerpt' => '样品验证能显著降低后续 OEM/ODM 量产风险。',
				'content' => '<p>样品阶段有助于确认尺寸、表面处理、包装方式和客户预期，能让采购、工程与制造团队在量产前形成一致。</p>',
			),
		),
	);
}

function ixg_seed_featured_products( $locale ) {
	if ( 'zh' === $locale ) {
		return array(
			array( 'name' => '航空级工业型材', 'category' => '工业型材', 'summary' => '面向高强度与高精度场景的铝合金型材。', 'price' => '样品价格可询', 'href' => '/contact-us' ),
			array( 'name' => 'T 型槽模块化型材', 'category' => '模块化系统', 'summary' => '适用于自动化产线、工作站和框架结构。', 'price' => '样品价格可询', 'href' => '/contact-us' ),
			array( 'name' => '桥梁与隧道配套构件', 'category' => '基础设施', 'summary' => '用于复杂项目环境的定制化结构部件。', 'price' => '按项目报价', 'href' => '/contact-us' ),
			array( 'name' => '舞台桁架系统', 'category' => '展演设备', 'summary' => '兼顾轻量化、强度与快速搭建效率。', 'price' => '样品价格可询', 'href' => '/contact-us' ),
			array( 'name' => '专业铝梯与脚手架', 'category' => '安全设备', 'summary' => '面向工业作业的稳定型登高解决方案。', 'price' => '样品价格可询', 'href' => '/contact-us' ),
		);
	}

	return array(
		array( 'name' => 'Aerospace-grade Extrusion', 'category' => 'Industrial Extrusions', 'summary' => 'High-strength aluminum profile options for demanding tolerance programs.', 'price' => 'Sample pricing on request', 'href' => '/contact-us' ),
		array( 'name' => 'T-slot Modular Profile', 'category' => 'Modular Systems', 'summary' => 'Ideal for automation frames, workstations, and configurable industrial layouts.', 'price' => 'Sample pricing on request', 'href' => '/contact-us' ),
		array( 'name' => 'Bridge & Tunnel Components', 'category' => 'Infrastructure', 'summary' => 'Custom assemblies for structurally complex project environments.', 'price' => 'Project-based quoting', 'href' => '/contact-us' ),
		array( 'name' => 'Stage Truss System', 'category' => 'Events', 'summary' => 'Lightweight structural systems for repeated deployment and clean assembly.', 'price' => 'Sample pricing on request', 'href' => '/contact-us' ),
		array( 'name' => 'Professional Ladders & Scaffolding', 'category' => 'Safety Equipment', 'summary' => 'Reliable access equipment for industrial operations and maintenance teams.', 'price' => 'Sample pricing on request', 'href' => '/contact-us' ),
	);
}
