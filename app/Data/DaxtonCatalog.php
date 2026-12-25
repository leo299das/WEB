<?php

namespace App\Data;

class DaxtonCatalog
{
    public static function company(): array
    {
        return [
            'name' => 'Daxton ITSS',
            'legal_name' => 'Daxton IT Services & Solutions Pvt. Ltd.',
            'tagline' => 'Enterprise AI, Workforce Intelligence & Cloud Resilience',
            'since' => '2021',
            'cin' => 'U72900PN2021PTC202497',
            'gst' => '27AAICD6057B1ZS',
            'email' => 'contact@daxtonitss.com',
            'phone' => '+91 92092 77079',
            'phone_raw' => '919209277079',
            'website' => 'https://daxtonitss.com',
            'offices' => [
                [
                    'label' => 'Registered HQ · Pune',
                    'city' => 'Pune',
                    'address' => 'Shop No. 6, Bramha Skyone, Sr No. 59/1A, Undri, Mohamadwadi, Pune, Maharashtra – 411060',
                    'coords' => '18.4631° N, 73.9082° E',
                    'hours' => 'Mon – Sat · 09:30 – 19:00 IST',
                ],
                [
                    'label' => 'Operations Hub · Satara',
                    'city' => 'Satara',
                    'address' => 'Office No. 5, Generation Building, Ajinkya Colony, Powai Naka, Satara, Maharashtra – 415001',
                    'coords' => '17.6868° N, 74.0009° E',
                    'hours' => 'Mon – Sat · 09:30 – 19:00 IST',
                ],
            ],
            'socials' => [
                [
                    'name' => 'Instagram',
                    'handle' => '@daxtonitss',
                    'url' => 'https://www.instagram.com/daxtonitss',
                    'desc' => 'Culture, product drops & engineering stories',
                ],
                [
                    'name' => 'LinkedIn',
                    'handle' => 'daxton-it-services-solutions-pvt-ltd-2021',
                    'url' => 'https://www.linkedin.com/company/daxton-it-services-solutions-pvt-ltd-2021',
                    'desc' => 'Enterprise insights & hiring updates',
                ],
                [
                    'name' => 'X (Twitter)',
                    'handle' => '@DaxtonItssPvt',
                    'url' => 'https://x.com/DaxtonItssPvt',
                    'desc' => 'Release notes & AI research signals',
                ],
                [
                    'name' => 'Facebook',
                    'handle' => 'fb.com/daxtonitss',
                    'url' => 'https://www.facebook.com/daxtonitss',
                    'desc' => 'Community highlights & training events',
                ],
            ],
            'channel_partner' => [
                'name' => 'Sumwave',
                'label' => 'Strategic Channel Partner',
                'url' => 'https://sumwave.ai',
                'description' => 'Together, Daxton ITSS and Sumwave bring Enterprise AI, Agentic CX, and the Workforce Intelligence Suite to global BPOs and enterprises.',
            ],
            'stats' => [
                ['value' => 4, 'suffix' => '+', 'label' => 'Proprietary SaaS Platforms', 'mono' => 'IP / 2021–2026'],
                ['value' => 60, 'suffix' => '%', 'label' => 'Faster Case & Doc Processing', 'mono' => 'APPI AI CORE'],
                ['value' => 99.99, 'suffix' => '%', 'decimals' => 2, 'label' => 'Target Core Availability', 'mono' => 'SLA BACKED'],
                ['value' => 70, 'suffix' => '%', 'label' => 'Back-Office Effort Reduced', 'mono' => 'RPA + LLM'],
            ],
        ];
    }

    public static function services(): array
    {
        return [
            [
                'index' => '01',
                'slug' => 'enterprise-ai',
                'title' => 'Enterprise AI',
                'short_title' => 'Enterprise AI',
                'eyebrow' => 'Agentic Systems · Copilots',
                'image' => '/images/ai-hardware-macro.jpg',
                'tagline' => 'Production-grade Agentic AI, Appi AI copilots, and intelligent document pipelines.',
                'hero_headline' => 'Operationalize Agentic AI Across Your Enterprise Stack',
                'hero_summary' => 'Move beyond isolated pilots. Daxton ITSS architects secure, governable AI systems—from Appi AI domain copilots and OCR/ICR document intelligence to predictive MLOps—deployed natively on AWS, Google Cloud, and Microsoft Azure.',
                'outcomes' => [
                    ['metric' => '35%+', 'label' => 'Knowledge worker productivity lift'],
                    ['metric' => '60%', 'label' => 'Faster document & case processing'],
                    ['metric' => '100%', 'label' => 'Tenant-isolated data governance'],
                ],
                'capabilities' => [
                    ['title' => 'Appi AI Enterprise Copilots', 'desc' => 'Context-aware assistants grounded in your internal SOPs, ticketing systems, and ERP/CRM records with role-based access control.'],
                    ['title' => 'Intelligent Document & OCR/ICR AI', 'desc' => 'Extract, validate, and route structured data from invoices, claims, KYC packs, and multi-format enterprise forms.'],
                    ['title' => 'Agentic Workflow Orchestration', 'desc' => 'Goal-driven multi-step agents that triage requests, execute API actions, and escalate exceptions with full audit trails.'],
                    ['title' => 'AutoML, LLMOps & AI Data Platforms', 'desc' => 'End-to-end model evaluation, drift monitoring, vector indexing, and cost-governed inference pipelines.'],
                ],
                'stack' => ['Azure OpenAI', 'AWS Bedrock', 'Vertex AI', 'Appi AI Engine', 'LangGraph', 'Kubernetes'],
                'faqs' => [
                    ['q' => 'How does Daxton ITSS deploy Enterprise AI without exposing proprietary data?', 'a' => 'We deploy tenant-isolated models and RAG pipelines inside your AWS, Azure, or Google Cloud VPC with role-based access control and zero public model training on your data.'],
                    ['q' => 'Can you build custom Appi AI copilots integrated with our ERP and CRM?', 'a' => 'Yes. Our Appi AI copilots connect securely via REST APIs to Salesforce, ServiceNow, SAP, and internal SOP knowledge bases.'],
                ],
            ],
            [
                'index' => '02',
                'slug' => 'cx-ccaas',
                'title' => 'CX & CCaaS',
                'short_title' => 'CX & CCaaS',
                'eyebrow' => 'Contact Centers · Voice AI',
                'image' => '/images/cx-command-center.jpg',
                'tagline' => 'Autonomous voice agents, real-time agent assist, and omnichannel contact center modernization.',
                'hero_headline' => 'Reimagine High-Volume Contact Centers for MNCs & BPOs',
                'hero_summary' => 'Unify voice, chat, email, and messaging on modern cloud contact center platforms. Reduce average handle time, automate routine resolutions, and equip every BPO agent with real-time AI guidance.',
                'outcomes' => [
                    ['metric' => '60–80%', 'label' => 'Routine inquiries auto-resolved'],
                    ['metric' => '40%', 'label' => 'Reduction in cost per interaction'],
                    ['metric' => '24/7', 'label' => 'Multilingual omnichannel coverage'],
                ],
                'capabilities' => [
                    ['title' => 'Autonomous Voice & Chat Agents', 'desc' => 'Natural-sounding conversational AI handling authentication, status lookups, scheduling, and tier-1 troubleshooting.'],
                    ['title' => 'Real-Time Agent Copilots', 'desc' => 'Live call transcription, next-best-action prompts, policy lookup, and automated post-call wrap-up notes.'],
                    ['title' => 'Omnichannel Routing & Orchestration', 'desc' => 'Seamless context preservation across voice, email, WhatsApp, SMS, and web chat with intelligent human handoff.'],
                    ['title' => 'QA & Workforce Integration', 'desc' => 'Native telemetry bridge into ManPlanDx, DaxaTrail, and QualDX for end-to-end capacity and quality governance.'],
                ],
                'stack' => ['Amazon Connect', 'Google CCAI', 'Azure Comm Services', 'QualDX + Appi AI', 'ManPlanDx'],
                'faqs' => [
                    ['q' => 'Which CCaaS platforms do you modernize and integrate?', 'a' => 'We engineer and migrate contact centers on Amazon Connect, Google CCAI, and Azure Communication Services, paired with custom voice bots and agent copilots.'],
                    ['q' => 'How do your CX & CCaaS solutions connect with BPO workforce and QA tools?', 'a' => 'Contact center telemetry flows directly into ManPlanDx for capacity planning, DaxaTrail for desktop analytics, and QualDX for automated transaction quality.'],
                ],
            ],
            [
                'index' => '03',
                'slug' => 'cybersecurity',
                'title' => 'Cybersecurity',
                'short_title' => 'Cybersecurity',
                'eyebrow' => 'Zero-Trust · SOC · VAPT',
                'image' => '/images/datacenter-corridor.jpg',
                'tagline' => 'Zero-Trust architecture, AI-powered threat detection, Managed SOC, and VAPT compliance.',
                'hero_headline' => 'Resilient Zero-Trust Security for Distributed Enterprises',
                'hero_summary' => 'Safeguard multi-cloud workloads, BPO delivery centers, and customer data with continuous vulnerability management, identity governance, and 24/7 threat response aligned to global compliance frameworks.',
                'outcomes' => [
                    ['metric' => 'Zero-Trust', 'label' => 'Identity & micro-segmented access'],
                    ['metric' => '24/7', 'label' => 'Continuous SOC monitoring'],
                    ['metric' => '100%', 'label' => 'VAPT & OWASP-hardened delivery'],
                ],
                'capabilities' => [
                    ['title' => 'Zero-Trust & IAM Governance', 'desc' => 'Least-privilege access, SSO/MFA enforcement, conditional policies, and privileged access management across hybrid teams.'],
                    ['title' => 'VAPT & Application Security', 'desc' => 'Deep web, API, and cloud penetration testing, OWASP Top 10 remediation, and secure SDLC hardening.'],
                    ['title' => 'Cloud & Workload Protection', 'desc' => 'CSPM, container security, WAF tuning, and automated policy guardrails across AWS, Azure, and GCP.'],
                    ['title' => 'Managed SOC & Compliance Readiness', 'desc' => 'AI-assisted SIEM correlation, rapid incident containment, and audit readiness for ISO 27001, SOC 2, and GDPR.'],
                ],
                'stack' => ['Entra & Sentinel', 'AWS Security Hub', 'Google Chronicle', 'Cloudflare Zero Trust', 'CrowdStrike'],
                'faqs' => [
                    ['q' => 'What does your VAPT and application security service cover?', 'a' => 'We perform web, API, and cloud penetration testing, OWASP Top 10 remediation, SQL-injection/XSS hardening, and secure SDLC code reviews.'],
                    ['q' => 'Do you support ISO 27001 and SOC 2 compliance readiness?', 'a' => 'Yes. Our Zero-Trust IAM, SIEM logging, and continuous vulnerability management align directly with ISO 27001, SOC 2, and enterprise client audits.'],
                ],
            ],
            [
                'index' => '04',
                'slug' => 'network-datacenter',
                'title' => 'Network & Data Center',
                'short_title' => 'Network & DC',
                'eyebrow' => 'SD-WAN · SASE · Hybrid Core',
                'image' => '/images/hero-campus.jpg',
                'tagline' => 'SD-WAN, SASE, multi-cloud interconnects, and high-availability data center engineering.',
                'hero_headline' => 'High-Availability Networks & Hybrid Data Centers Built for Scale',
                'hero_summary' => 'Eliminate latency bottlenecks across global BPO floors and hybrid cloud environments. We design, migrate, and automate software-defined networks and resilient data center infrastructure.',
                'outcomes' => [
                    ['metric' => '99.99%', 'label' => 'Target core network availability'],
                    ['metric' => 'Multi-Cloud', 'label' => 'Direct AWS, Azure & GCP peering'],
                    ['metric' => 'SASE', 'label' => 'Unified edge & branch security'],
                ],
                'capabilities' => [
                    ['title' => 'Enterprise SD-WAN & SASE', 'desc' => 'Application-aware routing, automated failover, and secure edge connectivity for multi-site BPO and corporate campuses.'],
                    ['title' => 'Data Center Modernization', 'desc' => 'Hyperconverged infrastructure, virtualization, disaster recovery replication, and workload migration with zero downtime.'],
                    ['title' => 'Multi-Cloud Connectivity', 'desc' => 'Low-latency private interconnects linking on-premise cores with AWS Direct Connect, Azure ExpressRoute, and Cloud Interconnect.'],
                    ['title' => 'Campus Wi-Fi & Network Automation', 'desc' => 'High-density wireless engineering, telemetry-driven troubleshooting, and infrastructure-as-code configuration.'],
                ],
                'stack' => ['Cisco', 'VMware VeloCloud', 'Juniper', 'AWS Direct Connect', 'Azure ExpressRoute', 'Fortinet'],
                'faqs' => [
                    ['q' => 'How does SD-WAN and SASE improve multi-site BPO operations?', 'a' => 'SD-WAN and SASE prioritize real-time voice/CCaaS traffic, automate failover across ISP links, and enforce consistent edge security for hybrid offices.'],
                    ['q' => 'Can you connect on-premise data centers to AWS, Azure, and GCP?', 'a' => 'Yes. We architect low-latency private interconnects via AWS Direct Connect, Azure ExpressRoute, and Google Cloud Interconnect.'],
                ],
            ],
            [
                'index' => '05',
                'slug' => 'rpa-ai-automation',
                'title' => 'RPA & AI Automation',
                'short_title' => 'RPA & AI',
                'eyebrow' => 'Intelligent Bots · Back-Office',
                'image' => '/images/editorial-workstation.jpg',
                'tagline' => 'Intelligent robotic process automation combining deterministic bots with LLM reasoning.',
                'hero_headline' => 'Eliminate Repetitive Back-Office & BPO Workloads',
                'hero_summary' => 'Pair deterministic RPA execution with AI document understanding and exception handling. Automate finance reconciliations, HR onboarding, claims adjudication, and CRM updates at enterprise scale.',
                'outcomes' => [
                    ['metric' => '70%', 'label' => 'Manual effort reduction in back-office'],
                    ['metric' => '<0.5%', 'label' => 'Exception rate with AI validation'],
                    ['metric' => '3–6 mo', 'label' => 'Typical enterprise ROI payback'],
                ],
                'capabilities' => [
                    ['title' => 'Unattended & Attended RPA Bots', 'desc' => 'High-volume batch processing bots and desktop co-bots that assist live agents with cross-application data entry.'],
                    ['title' => 'Cognitive Document Automation', 'desc' => 'Combine OCR and Appi AI reasoning to process unstructured emails, PDFs, and purchase orders automatically.'],
                    ['title' => 'API & Legacy System Bridging', 'desc' => 'Connect modern cloud SaaS platforms with legacy ERP, mainframe, and Citrix environments without invasive rewrites.'],
                    ['title' => 'Bot Governance & Control Room', 'desc' => 'Centralized scheduling, credential vaulting, SLA alerting, and audit logging for every automated transaction.'],
                ],
                'stack' => ['Power Automate', 'UiPath', 'Python Automation', 'Appi AI', 'DsynQ 360'],
                'faqs' => [
                    ['q' => 'What processes deliver the fastest ROI with RPA & AI automation?', 'a' => 'High-volume invoice/claims processing, finance reconciliations, CRM/ERP data entry, and email triage typically achieve full payback within 3–6 months.'],
                    ['q' => 'How is AI-augmented RPA different from traditional screen-scraping bots?', 'a' => 'By combining deterministic bots with Appi AI document understanding, our workflows handle unstructured PDFs and emails without breaking on minor layout changes.'],
                ],
            ],
            [
                'index' => '06',
                'slug' => 'business-intelligence',
                'title' => 'Business Intelligence',
                'short_title' => 'BI & Analytics',
                'eyebrow' => 'Executive Telemetry · ETL',
                'image' => '/images/team-studio.jpg',
                'tagline' => 'Executive analytics, automated ETL pipelines, and real-time operational scorecards.',
                'hero_headline' => 'Turn Operational Telemetry into Executive Decisions',
                'hero_summary' => 'Consolidate fragmented contact center, ERP, financial, and workforce data into governed warehouses and real-time BI dashboards—empowering leadership with clear visibility into margins, SLAs, and defect costs.',
                'outcomes' => [
                    ['metric' => 'Real-Time', 'label' => 'Executive & LOB KPI visibility'],
                    ['metric' => 'Single', 'label' => 'Governed enterprise source of truth'],
                    ['metric' => 'Automated', 'label' => 'Scheduled ETL via DsynQ 360'],
                ],
                'capabilities' => [
                    ['title' => 'Executive & BPO Operations Dashboards', 'desc' => 'Drill-down scorecards tracking SLA attainment, AHT, CSAT, shrinkage, defect financial loss, and revenue per seat.'],
                    ['title' => 'Automated ETL & Data Warehousing', 'desc' => 'High-throughput ingestion and transformation powered by DsynQ 360 into Snowflake, BigQuery, Redshift, or Azure Synapse.'],
                    ['title' => 'Predictive & Prescriptive Modeling', 'desc' => 'Forecast volume spikes, attrition risk, and capacity gaps before they impact client SLAs.'],
                    ['title' => 'Self-Service & Embedded Analytics', 'desc' => 'Role-based reporting portals with row-level security for client stakeholders and delivery directors.'],
                ],
                'stack' => ['Power BI', 'Looker Studio', 'QuickSight', 'DsynQ 360', 'BigQuery', 'Azure Synapse'],
                'faqs' => [
                    ['q' => 'How do you automate Excel and fragmented operational reporting?', 'a' => 'We use DsynQ 360 to ingest Excel, dialer, and ERP data through governed ETL pipelines into centralized data warehouses feeding Power BI or Looker.'],
                    ['q' => 'Can leadership view real-time SLA, shrinkage, and defect loss KPIs?', 'a' => 'Yes. Our BI dashboards consolidate ManPlanDx, DaxaTrail, and QualDX metrics with row-level security for operations and executives.'],
                ],
            ],
        ];
    }

    public static function products(): array
    {
        return [
            [
                'index' => '01',
                'slug' => 'manplan-dx',
                'name' => 'ManPlanDx',
                'suite' => 'Workforce Intelligence Suite',
                'status' => 'Production SaaS',
                'badge' => 'WFM · LTCP · Seat Planning',
                'image' => '/images/editorial-workstation.jpg',
                'tagline' => 'Enterprise WFM solution for Long-Term Capacity Planning (LTCP), Erlang-C forecasting, and multi-site seat planning.',
                'summary' => 'Align headcount, hiring pipelines, and physical workstation capacity with fluctuating client demand. ManPlanDx combines 52-week LTCP, Erlang-C capacity planning, multi-site seat planning, what-if modeling, and structured approval workflows.',
                'metrics' => [
                    ['k' => '52-Week', 'v' => 'LTCP Rolling Horizon'],
                    ['k' => 'Erlang-C', 'v' => 'Locked Formula Governance'],
                    ['k' => 'Multi-Site', 'v' => 'ODC & Seat Gap Matrix'],
                ],
                'highlights' => [
                    'Enterprise WFM solution with Erlang-C & shrinkage-adjusted capacity planning',
                    '52-week Long-Term Capacity Planning (LTCP) with talent waterfall & nesting curves',
                    'Multi-site Seat Planning with ODC separation, Ramp Finder & desk-sharing ratios',
                    'Interactive what-if scenario modeling and executive approval workflows',
                ],
                'modules' => [
                    ['title' => 'Demand & Volume Forecasting', 'desc' => 'Model inbound call, chat, and back-office volumes with seasonality, growth ramps, and RPA deflection.'],
                    ['title' => 'Shrinkage & Attrition Governance', 'desc' => 'Track planned/unplanned shrinkage, training batches, and graduated nesting productivity curves.'],
                    ['title' => 'Multi-Site Seat Planning Matrix', 'desc' => 'Allocate physical workstations across buildings, floors, and dedicated ODCs with live Seat Gap heatmaps.'],
                    ['title' => 'Executive Freeze & Audit Trail', 'desc' => 'Lock approved capacity plans with full version history, formula locking, and variance reporting.'],
                ],
                'faqs' => [
                    ['q' => 'How does ManPlanDx differ from spreadsheet-based capacity planning?', 'a' => 'ManPlanDx replaces error-prone Excel sheets with a governed WFM solution featuring locked Erlang-C formulas, reason-based override audit trails, Plan Health diagnostics, and automated multi-level approvals.'],
                    ['q' => 'Does ManPlanDx support both LTCP and physical seat planning?', 'a' => 'Yes. Long-Term Capacity Planning (LTCP) headcount outputs flow directly into the Seat Planning matrix to calculate physical workstation gaps across facilities, floors, and dedicated ODCs.'],
                ],
            ],
            [
                'index' => '02',
                'slug' => 'daxatrail',
                'name' => 'DaxaTrail',
                'suite' => 'Workforce Intelligence Suite',
                'status' => 'Production SaaS',
                'badge' => 'Desktop Monitoring Tool',
                'image' => '/images/cx-command-center.jpg',
                'tagline' => 'Agent desktop monitoring software, Time & Motion study automation, and AI compliance telemetry for distributed teams.',
                'summary' => 'Gain objective visibility into hybrid and in-office BPO operations. DaxaTrail delivers lightweight application/URL telemetry, AUX & idle tracking, automated Time & Motion studies, and AI face & phone compliance detection.',
                'metrics' => [
                    ['k' => '4-Step', 'v' => 'Auto Time & Motion Study'],
                    ['k' => 'AI Guard', 'v' => 'Face & No-Phone Check'],
                    ['k' => 'Low CPU', 'v' => 'Zero Endpoint Lag'],
                ],
                'highlights' => [
                    'Lightweight software for agent desktop monitoring without endpoint lag',
                    'Real-time productive vs. idle, AUX, and screen-lock telemetry',
                    'Automated 4-step Time & Motion study with screen & URL timestamps',
                    'Continuous AI face recognition & mobile-phone compliance monitoring',
                ],
                'modules' => [
                    ['title' => 'Agent Desktop Monitoring & Telemetry', 'desc' => 'Track active sessions, application/website usage, AUX breaks, and screen-lock history in real time.'],
                    ['title' => 'Automated Time & Motion Studies', 'desc' => 'Capture exact task durations with screen names and URLs to pinpoint workflow bottlenecks.'],
                    ['title' => 'AI Face & Phone Compliance Guardrails', 'desc' => 'Detect unregistered faces, absent users, multiple persons, and mobile-phone photography with snapshot evidence.'],
                    ['title' => 'Executive Hygiene & WFM Dashboards', 'desc' => 'Unified productivity and compliance scorecards complementary to infrastructure tools like Datadog.'],
                ],
                'faqs' => [
                    ['q' => 'Does DaxaTrail slow down agent workstations?', 'a' => 'No. DaxaTrail uses a lightweight Windows endpoint agent engineered for minimal CPU and memory overhead across large BPO delivery floors.'],
                    ['q' => 'Can DaxaTrail enforce no-phone and registered-user-only ODC policies?', 'a' => 'Yes. Its AI compliance engine detects mobile phones, strangers, and absent users, automatically routing encrypted evidence snapshots to managers.'],
                ],
            ],
            [
                'index' => '03',
                'slug' => 'dsynq-360',
                'name' => 'DsynQ 360',
                'suite' => 'Enterprise Data Core',
                'status' => 'Production Platform',
                'badge' => 'ETL · Excel Automation',
                'image' => '/images/datacenter-corridor.jpg',
                'tagline' => 'Automated B2B ETL platform to upload Excel through ETL, run data cleansing, and feed enterprise data warehouses.',
                'summary' => 'Eliminate brittle custom scripts and manual spreadsheet uploads. DsynQ 360 validates schemas, performs automated data cleansing, deduplicates records, and syncs clean telemetry straight into Snowflake, BigQuery, Redshift, or Azure Synapse.',
                'metrics' => [
                    ['k' => 'Zero-Code', 'v' => 'Excel Through ETL'],
                    ['k' => 'Auto-Clean', 'v' => 'Schema & Dedup Rules'],
                    ['k' => 'Cloud Sync', 'v' => 'Snowflake / BigQuery'],
                ],
                'highlights' => [
                    'Upload Excel through ETL with automated schema validation and error quarantine',
                    'Automate Excel, CSV, API, and database ingestion on governed schedules',
                    'Built-in data cleansing, deduplication, and normalization rules engine',
                    'High-throughput loading into Snowflake, BigQuery, Redshift, Azure Synapse & data lakes',
                ],
                'modules' => [
                    ['title' => 'Excel & Multi-Source ETL Ingestion', 'desc' => 'Automate Excel workbook, CSV, REST API, SQL Server, PostgreSQL, and SFTP ingestion without manual prep.'],
                    ['title' => 'Automated Data Cleansing Core', 'desc' => 'Standardize formats, deduplicate records, validate mandatory columns, and quarantine malformed rows.'],
                    ['title' => 'Data Warehouse & Data Lake Sync', 'desc' => 'Incremental checkpointed loading into cloud data warehouses and data lakes with retry resilience.'],
                    ['title' => 'Pipeline Observability & Security', 'desc' => 'Real-time job health, throughput metrics, dead-letter alerting, and encrypted connection credentials.'],
                ],
                'faqs' => [
                    ['q' => 'Can business teams upload Excel files through ETL without writing code?', 'a' => 'Yes. DsynQ 360 allows operations and finance teams to upload Excel through ETL templates where schemas, data types, and cleansing rules are validated automatically.'],
                    ['q' => 'Which data warehouses and BI tools does DsynQ 360 support?', 'a' => 'DsynQ 360 feeds SQL Server, PostgreSQL, BigQuery, Snowflake, Azure Synapse, Amazon Redshift, and Power BI / Looker Studio.'],
                ],
            ],
            [
                'index' => '04',
                'slug' => 'qualdx',
                'name' => 'QualDX',
                'suite' => 'Workforce Intelligence Suite',
                'status' => 'Powered by Appi AI',
                'badge' => 'Quality Monitoring & QA',
                'image' => '/images/ai-hardware-macro.jpg',
                'tagline' => 'AI quality monitoring & reporting tool to automate transaction quality across calls, emails, and support queues.',
                'summary' => 'Purpose-built for high-compliance BPO and IT service desks. QualDX uses Appi AI to audit calls and emails, detect fatal vs. non-fatal defects, quantify financial defect loss, and drive Training Need Analysis.',
                'metrics' => [
                    ['k' => '100%', 'v' => 'Auto-Audited Queues'],
                    ['k' => 'Loss $', 'v' => 'Financial Defect Impact'],
                    ['k' => 'TNA Loop', 'v' => 'Auto Coaching Plans'],
                ],
                'highlights' => [
                    'Automate transaction quality across calls, emails, and support tickets with Appi AI',
                    'Configurable quality monitoring tool with queue/LOB scorecards & weekly/monthly quotas',
                    'Fatal vs. non-fatal defect detection with quantified financial defect loss reporting',
                    'Executive quality reporting tool with Training Need Analysis (TNA) & knowledge base',
                ],
                'modules' => [
                    ['title' => 'Queue & Parameter Studio', 'desc' => 'Admins define custom QA categories, weighted parameters, and fatal/non-fatal rules per queue, process, or LOB.'],
                    ['title' => 'Appi AI Call & Email Auditing', 'desc' => 'Integrates with calling and email software to automate transaction quality and flag compliance defects.'],
                    ['title' => 'Sampling & Quota Governance', 'desc' => 'Configure exact audit quotas—how many calls, emails, or transactions are audited per agent per week or month.'],
                    ['title' => 'Financial Defect Loss & TNA', 'desc' => 'Translate quality defects into quantified financial impact and automatically map recurring errors to coaching plans.'],
                ],
                'faqs' => [
                    ['q' => 'How does QualDX automate transaction quality across calls and emails?', 'a' => 'QualDX connects to your calling and email platforms and uses Appi AI to evaluate 100% or quota-sampled interactions against your queue-specific QA parameters.'],
                    ['q' => 'Can QA admins control how many transactions are audited per agent?', 'a' => 'Yes. Admins can set exact weekly or monthly audit quotas per agent, queue, or line of business.'],
                ],
            ],
        ];
    }

    public static function smbServices(): array
    {
        return [
            [
                'slug' => 'custom-software-development',
                'title' => 'Custom Software Development',
                'tag' => 'MVP · ERP · Portals',
                'desc' => 'Tailored web applications, internal business portals, SaaS MVPs, legacy modernization, and third-party API integrations built for growing businesses.',
                'deliverables' => ['Laravel & Full-Stack Web Apps', 'Internal Ops & CRM Portals', 'REST & GraphQL API Ecosystems', 'SaaS MVP Architecture'],
            ],
            [
                'slug' => 'website-development',
                'title' => 'Website Development & Designing',
                'tag' => 'UI/UX · Speed · SEO',
                'desc' => 'High-converting corporate websites, responsive web design, e-commerce storefronts, and database-driven web portals engineered for speed, SEO, and mobile UX.',
                'deliverables' => ['Custom Editorial UI/UX Design', 'Responsive Animated Frontends', 'E-Commerce & Booking Flows', 'Schema & Core Web Vitals SEO'],
            ],
            [
                'slug' => 'digital-marketing',
                'title' => 'Digital Marketing & SEO',
                'tag' => 'SEO · PPC · Social',
                'desc' => 'Full-funnel SEO, SEM/PPC campaigns, social media marketing, and lead-generation automation to boost search rankings and qualified pipeline.',
                'deliverables' => ['Technical & Local SEO', 'Google Ads (SEM / PPC)', 'Instagram & LinkedIn Growth', 'GA4 Attribution Dashboards'],
            ],
            [
                'slug' => 'managed-it-support',
                'title' => 'Managed IT Support',
                'tag' => '24/7 · SLA · Cloud',
                'desc' => 'Proactive system monitoring, endpoint maintenance, automated backups, and SLA-backed helpdesk continuity for SMB operations.',
                'deliverables' => ['24/7 Endpoint Monitoring', 'Microsoft 365 & Google Workspace', 'Automated Cloud Backups', 'Remote & On-Site Escalations'],
            ],
            [
                'slug' => 'it-consulting',
                'title' => 'IT Consulting',
                'tag' => 'Advisory · Audits',
                'desc' => 'Practical technology roadmaps, cloud readiness assessments, system architecture reviews, and digital transformation advisory.',
                'deliverables' => ['Architecture & Security Audits', 'Cloud Migration Roadmaps', 'AI Readiness Workshops', 'Vendor & Cost Optimization'],
            ],
        ];
    }

    public static function cloudPartners(): array
    {
        return [
            [
                'short' => 'AWS',
                'name' => 'Amazon Web Services',
                'focus' => 'Cloud Infrastructure · Bedrock AI · Amazon Connect',
                'description' => 'Architecting scalable multi-account AWS landing zones, Amazon Connect CCaaS deployments, Bedrock generative AI workflows, and automated disaster recovery.',
            ],
            [
                'short' => 'GCP',
                'name' => 'Google Cloud',
                'focus' => 'Vertex AI · Google CCAI · BigQuery',
                'description' => 'Building high-throughput data warehouses on BigQuery, conversational AI via Google CCAI, and Gemini-powered enterprise copilots on Vertex AI.',
            ],
            [
                'short' => 'Azure',
                'name' => 'Microsoft Azure',
                'focus' => 'Azure OpenAI · Entra ID · Power BI & Sentinel',
                'description' => 'Delivering enterprise Azure OpenAI integrations, multi-tenant cloud SaaS workloads, Zero-Trust identity with Entra ID, and Sentinel SOC operations.',
            ],
        ];
    }

    public static function caseStudies(): array
    {
        return [
            [
                'product' => 'ManPlanDx',
                'client_type' => 'Multi-Site BPO Operator',
                'headline' => 'Eliminating seat shortages across primary hubs while recovering idle desk spend',
                'metric' => '52-Wk',
                'metric_label' => 'Locked rolling capacity visibility',
                'summary' => 'Replaced fragile spreadsheet models with governed Erlang-C forecasting and a unified physical seat matrix across dedicated ODC floors.',
                'image' => '/images/editorial-workstation.jpg',
                'slug' => 'manplan-dx',
            ],
            [
                'product' => 'DaxaTrail',
                'client_type' => 'Hybrid Contact Center',
                'headline' => 'Closing idle/AUX blind spots with zero-lag desktop & AI compliance telemetry',
                'metric' => '100%',
                'metric_label' => 'Continuous ODC compliance coverage',
                'summary' => 'Automated 4-step Time & Motion studies and enforced continuous registered-user & no-phone compliance without slowing agent endpoints.',
                'image' => '/images/cx-command-center.jpg',
                'slug' => 'daxatrail',
            ],
            [
                'product' => 'DsynQ 360',
                'client_type' => 'Enterprise Finance & Ops',
                'headline' => 'Replacing brittle custom scripts with governed multi-source ETL pipelines',
                'metric' => '0 Code',
                'metric_label' => 'Excel-to-warehouse ingestion',
                'summary' => 'Empowered operations teams to upload Excel directly through schema-validated ETL with automatic deduplication into cloud warehouses.',
                'image' => '/images/datacenter-corridor.jpg',
                'slug' => 'dsynq-360',
            ],
            [
                'product' => 'QualDX',
                'client_type' => 'High-Compliance Service Desk',
                'headline' => 'Automating transaction quality audits across voice calls and email escalations',
                'metric' => 'Appi AI',
                'metric_label' => 'Defect loss & TNA automation',
                'summary' => 'Shifted QA from manual 3% sampling to intelligent quota-governed audits quantifying financial defect impact and guiding agent coaching.',
                'image' => '/images/ai-hardware-macro.jpg',
                'slug' => 'qualdx',
            ],
        ];
    }

    public static function instagramGallery(): array
    {
        return [
            [
                'image' => '/images/culture-whiteboard.jpg',
                'category' => 'AI Lab',
                'caption' => 'Mapping multi-agent orchestration paths for Appi AI enterprise copilots inside the studio.',
                'tag' => 'ARCHITECTURE',
                'likes' => '428',
                'date' => '2 days ago',
            ],
            [
                'image' => '/images/office-exterior.jpg',
                'category' => 'Inside Daxton',
                'caption' => 'Golden hour over our Maharashtra engineering hubs — Pune HQ & Satara Operations.',
                'tag' => 'CAMPUS',
                'likes' => '612',
                'date' => '5 days ago',
            ],
            [
                'image' => '/images/insta-desk-detail.jpg',
                'category' => 'Products',
                'caption' => 'Quiet mornings before release sprints. Shipping ManPlanDx & QualDX with precision.',
                'tag' => 'CRAFT',
                'likes' => '509',
                'date' => '1 week ago',
            ],
            [
                'image' => '/images/team-studio.jpg',
                'category' => 'Culture',
                'caption' => 'Cross-functional architecture reviews around the oak table — zero bloat, pure shipping.',
                'tag' => 'TEAM',
                'likes' => '743',
                'date' => '2 weeks ago',
            ],
            [
                'image' => '/images/ai-hardware-macro.jpg',
                'category' => 'AI Lab',
                'caption' => 'Tenant-isolated inference infrastructure engineered for zero-leakage enterprise governance.',
                'tag' => 'INFRA',
                'likes' => '389',
                'date' => '3 weeks ago',
            ],
            [
                'image' => '/images/hero-campus.jpg',
                'category' => 'Inside Daxton',
                'caption' => 'After hours in the command atrium. Building systems that stay online at 99.99%.',
                'tag' => 'OPERATIONS',
                'likes' => '814',
                'date' => '1 month ago',
            ],
        ];
    }

    public static function careers(): array
    {
        return [
            [
                'role' => 'Senior Laravel & Full-Stack Engineer',
                'location' => 'Pune / Satara / Hybrid',
                'type' => 'Full-Time',
                'team' => 'Product Engineering',
                'summary' => 'Architect multi-tenant SaaS backends powering ManPlanDx, DaxaTrail, and QualDX with PHP 8.2+, Laravel, queues, and clean API contracts.',
            ],
            [
                'role' => 'AI / LLM Systems Engineer',
                'location' => 'Pune / Hybrid',
                'type' => 'Full-Time',
                'team' => 'Appi AI Lab',
                'summary' => 'Build RAG pipelines, agentic workflows, OCR/ICR extractors, and evaluation harnesses across Azure OpenAI, Bedrock, and Vertex AI.',
            ],
            [
                'role' => 'Frontend Motion & UI Engineer',
                'location' => 'Satara / Remote',
                'type' => 'Full-Time',
                'team' => 'Design Engineering',
                'summary' => 'Craft ultra-responsive, animated web experiences and executive BI interfaces with obsessive attention to typography and performance.',
            ],
            [
                'role' => 'Cloud & Cybersecurity Analyst (SOC / VAPT)',
                'location' => 'Pune / On-Site',
                'type' => 'Full-Time',
                'team' => 'Trust & Infra',
                'summary' => 'Run web/API penetration tests, tune Sentinel SIEM rules, and harden Zero-Trust IAM deployments for enterprise BPO environments.',
            ],
            [
                'role' => 'Software Development & AI Intern',
                'location' => 'Satara / Pune',
                'type' => 'Internship',
                'team' => 'Daxton Academy',
                'summary' => 'Structured hands-on training and live product engineering mentorship in Full-Stack Web, AI Automation, Data Science, or Digital Growth.',
            ],
        ];
    }
}
