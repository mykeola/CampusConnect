#!/usr/bin/env python3
"""
CampusConnect Presentation Generator
Generates a 16:9 PowerPoint (.pptx) presentation for the academic project,
including student-supplied empirical test screenshots.
"""

import os
from pptx import Presentation
from pptx.util import Inches, Pt
from pptx.dml.color import RGBColor
from pptx.enum.text import PP_ALIGN
from pptx.enum.shapes import MSO_SHAPE

def create_presentation():
    prs = Presentation()
    prs.slide_width = Inches(13.333)
    prs.slide_height = Inches(7.5)

    # Color Palette
    PRIMARY = RGBColor(15, 23, 42)      # Deep Slate / Navy
    ACCENT = RGBColor(79, 70, 229)      # Indigo
    ACCENT_LIGHT = RGBColor(99, 102, 241)
    BG_LIGHT = RGBColor(248, 250, 252)  # Off-white / Ice
    TEXT_MAIN = RGBColor(30, 41, 59)    # Dark Charcoal
    TEXT_MUTED = RGBColor(100, 116, 139)# Slate Gray
    WHITE = RGBColor(255, 255, 255)
    CARD_BG = RGBColor(255, 255, 255)
    CARD_BORDER = RGBColor(226, 232, 240)
    SUCCESS = RGBColor(16, 185, 129)    # Emerald

    blank_layout = prs.slide_layouts[6]

    def add_header(slide, title_text, category_text="CAMPUSCONNECT ACADEMIC PRESENTATION"):
        cat_box = slide.shapes.add_textbox(Inches(0.8), Inches(0.4), Inches(11), Inches(0.35))
        tf_cat = cat_box.text_frame
        tf_cat.word_wrap = True
        p_cat = tf_cat.paragraphs[0]
        p_cat.text = category_text.upper()
        p_cat.font.size = Pt(11)
        p_cat.font.bold = True
        p_cat.font.color.rgb = ACCENT

        title_box = slide.shapes.add_textbox(Inches(0.8), Inches(0.7), Inches(11.5), Inches(0.8))
        tf_title = title_box.text_frame
        tf_title.word_wrap = True
        p_title = tf_title.paragraphs[0]
        p_title.text = title_text
        p_title.font.size = Pt(26)
        p_title.font.bold = True
        p_title.font.color.rgb = PRIMARY

    def add_card(slide, left, top, width, height, bg_color=CARD_BG, border_color=CARD_BORDER):
        shape = slide.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, left, top, width, height)
        shape.fill.solid()
        shape.fill.fore_color.rgb = bg_color
        if border_color:
            shape.line.color.rgb = border_color
            shape.line.width = Pt(1.5)
        else:
            shape.line.fill.background()
        return shape

    # ==========================================
    # SLIDE 1: Title Slide (Dark Theme)
    # ==========================================
    s1 = prs.slides.add_slide(blank_layout)
    bg1 = s1.shapes.add_shape(MSO_SHAPE.RECTANGLE, 0, 0, Inches(13.333), Inches(7.5))
    bg1.fill.solid()
    bg1.fill.fore_color.rgb = PRIMARY
    bg1.line.fill.background()

    badge = s1.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(1.0), Inches(1.2), Inches(3.2), Inches(0.45))
    badge.fill.solid()
    badge.fill.fore_color.rgb = RGBColor(30, 41, 59)
    badge.line.color.rgb = ACCENT_LIGHT
    tf_b = badge.text_frame
    p_b = tf_b.paragraphs[0]
    p_b.text = "DATA COMMUNICATION & NETWORKING"
    p_b.font.size = Pt(9.5)
    p_b.font.bold = True
    p_b.font.color.rgb = ACCENT_LIGHT
    p_b.alignment = PP_ALIGN.CENTER

    t_box = s1.shapes.add_textbox(Inches(1.0), Inches(1.9), Inches(11.3), Inches(2.2))
    tf1 = t_box.text_frame
    tf1.word_wrap = True
    p1 = tf1.paragraphs[0]
    p1.text = "CampusConnect"
    p1.font.size = Pt(48)
    p1.font.bold = True
    p1.font.color.rgb = WHITE

    p1_sub = tf1.add_paragraph()
    p1_sub.text = "Design and Implementation of a RESTful API Gateway for Campus Information and Third-Party Service Integration Using Laravel and MySQL"
    p1_sub.font.size = Pt(20)
    p1_sub.font.color.rgb = RGBColor(203, 213, 225)
    p1_sub.space_before = Pt(14)

    h_data = [
        ("Architecture", "Modular Monolith + MVCS"),
        ("Data Exchange", "Stateless REST / JSON / HTTP"),
        ("Cloud Integrations", "5 External APIs Aggregated")
    ]
    for i, (k, v) in enumerate(h_data):
        c = add_card(s1, Inches(1.0 + i * 3.8), Inches(4.7), Inches(3.5), Inches(1.6), RGBColor(30, 41, 59), RGBColor(51, 65, 85))
        tb = s1.shapes.add_textbox(Inches(1.2 + i * 3.8), Inches(4.9), Inches(3.1), Inches(1.2))
        tf = tb.text_frame
        p_k = tf.paragraphs[0]
        p_k.text = k.upper()
        p_k.font.size = Pt(11)
        p_k.font.bold = True
        p_k.font.color.rgb = ACCENT_LIGHT
        p_v = tf.add_paragraph()
        p_v.text = v
        p_v.font.size = Pt(14)
        p_v.font.color.rgb = WHITE
        p_v.font.bold = True
        p_v.space_before = Pt(6)

    # ==========================================
    # SLIDE 2: The Problem Space
    # ==========================================
    s2 = prs.slides.add_slide(blank_layout)
    add_header(s2, "The Problem: The 'Direct-to-Provider' Architecture")

    add_card(s2, Inches(0.8), Inches(1.8), Inches(5.6), Inches(5.0))
    tb2_l = s2.shapes.add_textbox(Inches(1.1), Inches(2.0), Inches(5.0), Inches(4.6))
    tf2_l = tb2_l.text_frame
    tf2_l.word_wrap = True
    p = tf2_l.paragraphs[0]
    p.text = "Direct Client Integration Bottlenecks"
    p.font.size = Pt(18)
    p.font.bold = True
    p.font.color.rgb = RGBColor(225, 29, 72)

    flaws = [
        ("Proliferation of Credentials", "Client devices must store and refresh 5+ separate API keys and secrets, expanding attack surfaces."),
        ("Excessive Roundtrips & Battery Drain", "Mobile devices on cellular networks perform multiple TLS handshakes to compile a single screen."),
        ("Schema Coupling & Fragility", "Any breaking change or API deprecation (e.g. Dark Sky) breaks every client in circulation."),
        ("Rate Limit Starvation", "Concurrent campus users exhaust unauthenticated third-party limits immediately with zero shared caching.")
    ]
    for title, desc in flaws:
        p_t = tf2_l.add_paragraph()
        p_t.text = "• " + title + ":"
        p_t.font.size = Pt(13)
        p_t.font.bold = True
        p_t.font.color.rgb = TEXT_MAIN
        p_t.space_before = Pt(10)
        p_d = tf2_l.add_paragraph()
        p_d.text = "   " + desc
        p_d.font.size = Pt(11.5)
        p_d.font.color.rgb = TEXT_MUTED

    add_card(s2, Inches(6.8), Inches(1.8), Inches(5.7), Inches(5.0), RGBColor(241, 245, 249))
    tb2_r = s2.shapes.add_textbox(Inches(7.1), Inches(2.0), Inches(5.1), Inches(4.6))
    tf2_r = tb2_r.text_frame
    tf2_r.word_wrap = True
    p = tf2_r.paragraphs[0]
    p.text = "The CampusConnect Gateway Solution"
    p.font.size = Pt(18)
    p.font.bold = True
    p.font.color.rgb = ACCENT

    solutions = [
        ("Unified Single Endpoint", "Clients connect strictly to /api/v1; one server-managed Sanctum Bearer token replaces 5 disparate API keys."),
        ("Server-Side Aggregation", "A single GET /api/v1/dashboard aggregates internal campus data with external services in one request."),
        ("Resilience & Graceful Fallback", "External service downtime never crashes the client app; partial responses are served with provider health status."),
        ("Shared Server-Side Cache", "Responses from weather and code APIs are cached centrally, slashing external roundtrips by over 90%.")
    ]
    for title, desc in solutions:
        p_t = tf2_r.add_paragraph()
        p_t.text = "✔ " + title + ":"
        p_t.font.size = Pt(13)
        p_t.font.bold = True
        p_t.font.color.rgb = TEXT_MAIN
        p_t.space_before = Pt(10)
        p_d = tf2_r.add_paragraph()
        p_d.text = "   " + desc
        p_d.font.size = Pt(11.5)
        p_d.font.color.rgb = TEXT_MUTED

    # ==========================================
    # SLIDE 3: Architecture: Modular Monolith + MVCS
    # ==========================================
    s3 = prs.slides.add_slide(blank_layout)
    add_header(s3, "Architecture: Modular Monolith with MVCS Pattern")

    modules = [
        ("Model (Data)", "Eloquent ORM", "Strong typing, strict fillable attributes, relations (Events/Announcements belongTo Users), and transactions."),
        ("View / Resource", "API Resources", "Decouples public JSON representations from database tables. Masks sensitive fields like password hashes."),
        ("Controller", "Thin & Read-Only", "Receives HTTP requests, executes Form Requests validation, queries authorization policies, and delegates."),
        ("Service Layer", "Fat Business Logic", "Coordinates domain operations, executes external API HTTP requests, caches data, and normalizes DTOs.")
    ]

    for i, (layer, tech, detail) in enumerate(modules):
        col = i % 2
        row = i // 2
        l = Inches(0.8 + col * 5.9)
        t = Inches(1.8 + row * 2.5)
        add_card(s3, l, t, Inches(5.6), Inches(2.2))
        tb = s3.shapes.add_textbox(l + Inches(0.25), t + Inches(0.2), Inches(5.1), Inches(1.8))
        tf = tb.text_frame
        tf.word_wrap = True
        p = tf.paragraphs[0]
        p.text = layer
        p.font.size = Pt(16)
        p.font.bold = True
        p.font.color.rgb = ACCENT

        p_sub = tf.add_paragraph()
        p_sub.text = tech
        p_sub.font.size = Pt(12)
        p_sub.font.bold = True
        p_sub.font.color.rgb = TEXT_MAIN

        p_det = tf.add_paragraph()
        p_det.text = detail
        p_det.font.size = Pt(11.5)
        p_det.font.color.rgb = TEXT_MUTED
        p_det.space_before = Pt(4)

    # ==========================================
    # SLIDE 4: Conceptual Framework & Data Flow
    # ==========================================
    s4 = prs.slides.add_slide(blank_layout)
    add_header(s4, "Conceptual Framework & End-to-End Request Flow")

    steps = [
        ("1. Client Request", "Browser, Mobile App, or Postman dispatches HTTP request (GET, POST, PATCH, DELETE) with Bearer token."),
        ("2. Gateway Routing", "Mounted under /api/v1. Sanctum verifies personal access token; rate limiters and CORS rules applied."),
        ("3. Form Validation", "Form Request classes strictly sanitize inputs. Invalids immediately return 422 Unprocessable Entity."),
        ("4. Thin Controller", "Checks Role Policies (student vs staff vs admin) and dispatches clean payload to dedicated Service."),
        ("5. Service & Persistence", "Service interacts with MySQL via transactions or calls External APIs via Guzzle with timeouts."),
        ("6. Resource Envelope", "Data normalized through DTOs and API Resources into standard JSON: {success, message, data, meta}.")
    ]

    for i, (title, desc) in enumerate(steps):
        col = i % 3
        row = i // 3
        l = Inches(0.8 + col * 3.9)
        t = Inches(1.8 + row * 2.5)
        add_card(s4, l, t, Inches(3.6), Inches(2.2))
        tb = s4.shapes.add_textbox(l + Inches(0.2), t + Inches(0.2), Inches(3.2), Inches(1.8))
        tf = tb.text_frame
        tf.word_wrap = True
        p = tf.paragraphs[0]
        p.text = title
        p.font.size = Pt(14)
        p.font.bold = True
        p.font.color.rgb = ACCENT

        p_d = tf.add_paragraph()
        p_d.text = desc
        p_d.font.size = Pt(11.5)
        p_d.font.color.rgb = TEXT_MUTED
        p_d.space_before = Pt(6)

    # ==========================================
    # SLIDE 5: Database & RBAC
    # ==========================================
    s5 = prs.slides.add_slide(blank_layout)
    add_header(s5, "Database Schema & Role-Based Authorization (RBAC)")

    add_card(s5, Inches(0.8), Inches(1.8), Inches(5.6), Inches(5.0))
    tb5_l = s5.shapes.add_textbox(Inches(1.1), Inches(2.0), Inches(5.0), Inches(4.6))
    tf5_l = tb5_l.text_frame
    tf5_l.word_wrap = True
    p = tf5_l.paragraphs[0]
    p.text = "Relational Data Entities (MySQL / MariaDB)"
    p.font.size = Pt(16)
    p.font.bold = True
    p.font.color.rgb = PRIMARY

    entities = [
        ("users", "id, name, email, password, role ('student'|'staff'|'admin'), timestamps"),
        ("events", "id, title, description, location, starts_at, ends_at, created_by (FK users)"),
        ("announcements", "id, title, content, published_at, created_by (FK users)"),
        ("api_integrations", "id, provider, name, status, last_synced_at, timestamps"),
        ("personal_access_tokens", "Sanctum token registry with SHA-256 hashed token hashes")
    ]
    for table, cols in entities:
        p_t = tf5_l.add_paragraph()
        p_t.text = "• Table: " + table
        p_t.font.size = Pt(12.5)
        p_t.font.bold = True
        p_t.font.color.rgb = ACCENT
        p_t.space_before = Pt(6)
        p_c = tf5_l.add_paragraph()
        p_c.text = "   " + cols
        p_c.font.size = Pt(11)
        p_c.font.color.rgb = TEXT_MUTED

    add_card(s5, Inches(6.8), Inches(1.8), Inches(5.7), Inches(5.0))
    tb5_r = s5.shapes.add_textbox(Inches(7.1), Inches(2.0), Inches(5.1), Inches(4.6))
    tf5_r = tb5_r.text_frame
    tf5_r.word_wrap = True
    p = tf5_r.paragraphs[0]
    p.text = "Role-Based Access Control (RBAC) Matrix"
    p.font.size = Pt(16)
    p.font.bold = True
    p.font.color.rgb = PRIMARY

    roles = [
        ("Student Role", "Read-only access across public events, announcements, dashboard, and integrations. Mutating actions strictly blocked (403 Forbidden)."),
        ("Staff Role", "Full read access; permission to create campus events and announcements; permission to edit/delete own created resources."),
        ("Admin Role", "Global authority; full CRUD across all campus resources; user management; integration configuration override.")
    ]
    for role, desc in roles:
        p_r = tf5_r.add_paragraph()
        p_r.text = "Role: " + role
        p_r.font.size = Pt(13)
        p_r.font.bold = True
        p_r.font.color.rgb = SUCCESS if "Admin" in role else (ACCENT if "Staff" in role else TEXT_MAIN)
        p_r.space_before = Pt(8)
        p_d = tf5_r.add_paragraph()
        p_d.text = desc
        p_d.font.size = Pt(11.5)
        p_d.font.color.rgb = TEXT_MUTED

    # ==========================================
    # SLIDE 6: Five External Cloud Integrations
    # ==========================================
    s6 = prs.slides.add_slide(blank_layout)
    add_header(s6, "External API Integrations: The Five Providers")

    apis = [
        ("1. GitHub REST API", "GET /api/v1/integrations/github/repositories", "Token-based / Keyless fallback", "Fetches developer repositories & profiles. Cached for 10 minutes to protect rate limits."),
        ("2. Open-Meteo API", "GET /api/v1/integrations/weather", "Zero-Auth (Public)", "Retrieves live campus temperature, wind, humidity. Translates WMO numeric codes into English."),
        ("3. JSONPlaceholder", "GET/POST/PATCH/DELETE /jsonplaceholder/posts", "Zero-Auth (Mock)", "Demonstrates full REST HTTP method routing, simulated mutations, and RFC-compliant status codes."),
        ("4. X (Twitter) API", "GET /api/v1/integrations/x/posts", "Bearer Token", "Campus real-time social search. Gracefully falls back to 503 PROVIDER_NOT_CONFIGURED when unconfigured."),
        ("5. Google Calendar", "GET /api/v1/integrations/google/calendar/events", "OAuth 2.0", "Enterprise schedule integration. Gracefully degrades when OAuth client credentials are unconfigured.")
    ]

    for i, (title, route, auth, desc) in enumerate(apis):
        col = i % 3 if i < 3 else (i - 3) % 2
        row = 0 if i < 3 else 1
        width = Inches(3.6) if i < 3 else Inches(5.6)
        left = Inches(0.8 + col * 3.9) if i < 3 else Inches(0.8 + col * 5.9)
        top = Inches(1.8 + row * 2.5)

        add_card(s6, left, top, width, Inches(2.2))
        tb = s6.shapes.add_textbox(left + Inches(0.2), top + Inches(0.15), width - Inches(0.4), Inches(1.9))
        tf = tb.text_frame
        tf.word_wrap = True
        p = tf.paragraphs[0]
        p.text = title
        p.font.size = Pt(14)
        p.font.bold = True
        p.font.color.rgb = ACCENT

        p_r = tf.add_paragraph()
        p_r.text = route
        p_r.font.size = Pt(10)
        p_r.font.bold = True
        p_r.font.color.rgb = TEXT_MAIN

        p_a = tf.add_paragraph()
        p_a.text = "Auth: " + auth
        p_a.font.size = Pt(10)
        p_a.font.color.rgb = ACCENT_LIGHT

        p_d = tf.add_paragraph()
        p_d.text = desc
        p_d.font.size = Pt(10.5)
        p_d.font.color.rgb = TEXT_MUTED
        p_d.space_before = Pt(3)

    # ==========================================
    # SLIDE 7: Signature Feature: Dashboard Aggregation
    # ==========================================
    s7 = prs.slides.add_slide(blank_layout)
    add_header(s7, "Signature Feature: Fault-Tolerant Dashboard Aggregation")

    add_card(s7, Inches(0.8), Inches(1.8), Inches(5.6), Inches(5.0))
    tb7_l = s7.shapes.add_textbox(Inches(1.1), Inches(2.0), Inches(5.0), Inches(4.6))
    tf7_l = tb7_l.text_frame
    tf7_l.word_wrap = True
    p = tf7_l.paragraphs[0]
    p.text = "Aggregated Endpoint: GET /api/v1/dashboard"
    p.font.size = Pt(16)
    p.font.bold = True
    p.font.color.rgb = PRIMARY

    p_body = tf7_l.add_paragraph()
    p_body.text = "DashboardService combines internal domain models with external cloud providers in a single coordinated payload:\n\n" \
                  "• Upcoming Events (Internal MySQL via EventService)\n" \
                  "• Recent Announcements (Internal MySQL via AnnouncementService)\n" \
                  "• Localized Campus Weather (Open-Meteo via WeatherService)\n" \
                  "• Developer Repositories (GitHub via GitHubService)\n" \
                  "• Social Updates (X via XService)\n" \
                  "• Academic Calendar (Google Calendar via CalendarService)"
    p_body.font.size = Pt(12)
    p_body.font.color.rgb = TEXT_MUTED

    add_card(s7, Inches(6.8), Inches(1.8), Inches(5.7), Inches(5.0), RGBColor(240, 253, 244), SUCCESS)
    tb7_r = s7.shapes.add_textbox(Inches(7.1), Inches(2.0), Inches(5.1), Inches(4.6))
    tf7_r = tb7_r.text_frame
    tf7_r.word_wrap = True
    p = tf7_r.paragraphs[0]
    p.text = "Zero Cascading Failures (Resilience Rule)"
    p.font.size = Pt(16)
    p.font.bold = True
    p.font.color.rgb = SUCCESS

    p_r_body = tf7_r.add_paragraph()
    p_r_body.text = "A core innovation of CampusConnect is graceful partial degradation:\n\n" \
                    "1. Isolated Provider Calls: Each external call is wrapped in defensive try-catch blocks with 10-second timeouts.\n\n" \
                    "2. Never 500 on Upstream Outage: If GitHub or Weather is down, the dashboard continues to serve internal events and notices seamlessly.\n\n" \
                    "3. Health Metadata Reporting: meta.providers explicitly flags each provider as 'available', 'unavailable', or 'not_configured'."
    p_r_body.font.size = Pt(12)
    p_r_body.font.color.rgb = TEXT_MAIN

    # ==========================================
    # SLIDE 8: SCREENSHOT EVIDENCE 1: Authentication & User Profile
    # ==========================================
    s8_img = prs.slides.add_slide(blank_layout)
    add_header(s8_img, "Empirical Evidence: Authentication & Token Management", "LIVE API DEMONSTRATION")

    if os.path.exists("admin-login.png"):
        add_card(s8_img, Inches(0.8), Inches(1.7), Inches(11.7), Inches(2.6))
        s8_img.shapes.add_picture("admin-login.png", Inches(1.0), Inches(1.8), Inches(11.3), Inches(2.4))

    if os.path.exists("admin-profile-detail.png"):
        add_card(s8_img, Inches(0.8), Inches(4.5), Inches(11.7), Inches(2.6))
        s8_img.shapes.add_picture("admin-profile-detail.png", Inches(1.0), Inches(4.6), Inches(11.3), Inches(2.4))

    # ==========================================
    # SLIDE 9: SCREENSHOT EVIDENCE 2: Events, Announcements & Weather
    # ==========================================
    s9_img = prs.slides.add_slide(blank_layout)
    add_header(s9_img, "Empirical Evidence: Resource CRUD & Weather Integration", "LIVE API DEMONSTRATION")

    if os.path.exists("create-new-event.png"):
        add_card(s9_img, Inches(0.8), Inches(1.6), Inches(5.7), Inches(2.6))
        s9_img.shapes.add_picture("create-new-event.png", Inches(0.9), Inches(1.7), Inches(5.5), Inches(2.4))

    announcement_img = "announcement.PNG" if os.path.exists("announcement.PNG") else ("announcement.png" if os.path.exists("announcement.png") else None)
    if announcement_img:
        add_card(s9_img, Inches(6.8), Inches(1.6), Inches(5.7), Inches(2.6))
        s9_img.shapes.add_picture(announcement_img, Inches(6.9), Inches(1.7), Inches(5.5), Inches(2.4))

    if os.path.exists("Weather-info-openmateo.png"):
        add_card(s9_img, Inches(0.8), Inches(4.4), Inches(11.7), Inches(2.7))
        s9_img.shapes.add_picture("Weather-info-openmateo.png", Inches(1.0), Inches(4.5), Inches(11.3), Inches(2.5))

    # ==========================================
    # SLIDE 10: Comparative Analysis & Excluded Case Studies
    # ==========================================
    s10 = prs.slides.add_slide(blank_layout)
    add_header(s10, "Academic Research: Comparative Analysis & Case Studies")

    cards8 = [
        ("Comparative Findings Across 5 APIs", [
            ("Authentication Divergence", "Ranging from zero-auth (Open-Meteo) to Token headers (GitHub) to OAuth 2.0 (Google)."),
            ("Rate Limit Variance", "From generous/unmetered (JSONPlaceholder) to strict quotas (GitHub 60/hr unauth, X developer limits)."),
            ("Response Translation", "WMO numeric codes and raw vendor keys converted to uniform, camelCase DTOs.")
        ]),
        ("Case Studies on Excluded APIs", [
            ("Mapbox (Excluded)", "Requires active credit card authorization during account creation, violating zero-friction academic reproducibility."),
            ("Facebook Graph API (Excluded)", "Meta mandates rigorous business review and verification audits before public search access is granted."),
            ("Dark Sky API (Deprecation Case Study)", "Acquired and retired by Apple in 2023; proves why adapter interfaces (WeatherProviderInterface) are critical.")
        ])
    ]

    for i, (title, items) in enumerate(cards8):
        l = Inches(0.8 + i * 5.9)
        add_card(s10, l, Inches(1.8), Inches(5.6), Inches(5.0))
        tb = s10.shapes.add_textbox(l + Inches(0.25), Inches(2.0), Inches(5.1), Inches(4.6))
        tf = tb.text_frame
        tf.word_wrap = True
        p = tf.paragraphs[0]
        p.text = title
        p.font.size = Pt(16)
        p.font.bold = True
        p.font.color.rgb = ACCENT

        for k, v in items:
            p_k = tf.add_paragraph()
            p_k.text = "• " + k + ":"
            p_k.font.size = Pt(12)
            p_k.font.bold = True
            p_k.font.color.rgb = TEXT_MAIN
            p_k.space_before = Pt(8)
            p_v = tf.add_paragraph()
            p_v.text = "   " + v
            p_v.font.size = Pt(11)
            p_v.font.color.rgb = TEXT_MUTED

    # ==========================================
    # SLIDE 11: Testing & Quality Assurance
    # ==========================================
    s11 = prs.slides.add_slide(blank_layout)
    add_header(s11, "Quality Assurance & Automated Test Results")

    test_stats = [
        ("28 Tests", "100% Passing", SUCCESS),
        ("111 Assertions", "Comprehensive", ACCENT),
        ("In-Memory SQLite", "Zero Side-Effects", PRIMARY),
        ("Http::fake()", "Zero Live Quota Cost", ACCENT_LIGHT)
    ]

    for i, (metric, sub, color) in enumerate(test_stats):
        l = Inches(0.8 + i * 2.95)
        add_card(s11, l, Inches(1.8), Inches(2.75), Inches(1.5))
        tb = s11.shapes.add_textbox(l + Inches(0.15), Inches(1.95), Inches(2.45), Inches(1.2))
        tf = tb.text_frame
        tf.word_wrap = True
        p = tf.paragraphs[0]
        p.text = metric
        p.font.size = Pt(22)
        p.font.bold = True
        p.font.color.rgb = color
        p.alignment = PP_ALIGN.CENTER
        p_s = tf.add_paragraph()
        p_s.text = sub
        p_s.font.size = Pt(11.5)
        p_s.font.color.rgb = TEXT_MUTED
        p_s.alignment = PP_ALIGN.CENTER

    add_card(s11, Inches(0.8), Inches(3.6), Inches(11.7), Inches(3.2))
    tb_b = s11.shapes.add_textbox(Inches(1.1), Inches(3.8), Inches(11.1), Inches(2.8))
    tf_b = tb_b.text_frame
    tf_b.word_wrap = True
    p = tf_b.paragraphs[0]
    p.text = "Automated Test Coverage Verification Breakdown"
    p.font.size = Pt(15)
    p.font.bold = True
    p.font.color.rgb = PRIMARY

    suites = [
        ("AuthTest (7 tests)", "User registration, duplicate email check, valid/invalid login, token revocation, 401 unauthenticated check."),
        ("EventTest (7 tests)", "Collection pagination, single retrieval, student blocked (403), staff create (201), date validation (422), creator ownership."),
        ("AnnouncementTest (4 tests)", "Public listing, student forbidden, staff create, admin delete permission."),
        ("IntegrationTest (6 tests)", "Mocked GitHub repos (200) & rate-limit (429), Open-Meteo weather (200), JSONPlaceholder CRUD, unconfigured fallbacks."),
        ("DashboardTest (2 tests)", "Full multi-provider aggregation and graceful degradation under upstream 500 outages.")
    ]
    for name, detail in suites:
        p_s = tf_b.add_paragraph()
        p_s.text = "✔ " + name + ": " + detail
        p_s.font.size = Pt(11)
        p_s.font.color.rgb = TEXT_MUTED
        p_s.space_before = Pt(4)

    # ==========================================
    # SLIDE 12: Academic Task Coverage Matrix
    # ==========================================
    s12 = prs.slides.add_slide(blank_layout)
    add_header(s12, "Academic Evidence: Coverage of the Seven Tasks")

    tasks = [
        ("Task 1", "RESTful Web Services", "docs/01-restful-web-services.md", "REST constraints, HTTP verbs, status codes, JSON exchange"),
        ("Task 2", "Conceptual Framework", "docs/02-conceptual-framework.md", "Architecture diagram, data & request flows, token security"),
        ("Task 3", "Comparative Analysis", "docs/03-api-comparative-analysis.md", "13-point matrix of 5 APIs + Mapbox/Dark Sky case studies"),
        ("Task 4", "Empirical Findings", "docs/04-api-integration-findings.md", "Actual request/response logs, status codes, limitations"),
        ("Task 5", "Tools & Technologies", "docs/05-api-development-tools.md", "Laravel 11, MySQL, Sanctum, Guzzle, Postman, Composer"),
        ("Task 6", "REST Implementation", "docs/06-laravel-rest-implementation.md", "MVCS codebase, Eloquent models, seeders, CRUD routes"),
        ("Task 7", "Proposed Architecture", "docs/07-proposed-architecture.md", "API Gateway justification vs fragmented client integration")
    ]

    for i, (t_num, t_name, doc, summary) in enumerate(tasks):
        top = Inches(1.7 + i * 0.75)
        add_card(s12, Inches(0.8), top, Inches(11.7), Inches(0.65))
        tb = s12.shapes.add_textbox(Inches(1.0), top + Inches(0.08), Inches(11.3), Inches(0.5))
        tf = tb.text_frame
        p = tf.paragraphs[0]
        p.text = f"{t_num}: {t_name}"
        p.font.size = Pt(12.5)
        p.font.bold = True
        p.font.color.rgb = ACCENT
        p_sub = tf.add_paragraph()
        p_sub.text = f"Artifact: {doc} | {summary}"
        p_sub.font.size = Pt(10.5)
        p_sub.font.color.rgb = TEXT_MUTED

    # ==========================================
    # SLIDE 13: Conclusion & Deliverables Summary
    # ==========================================
    s13 = prs.slides.add_slide(blank_layout)
    bg13 = s13.shapes.add_shape(MSO_SHAPE.RECTANGLE, 0, 0, Inches(13.333), Inches(7.5))
    bg13.fill.solid()
    bg13.fill.fore_color.rgb = PRIMARY
    bg13.line.fill.background()

    tb13 = s13.shapes.add_textbox(Inches(1.0), Inches(1.5), Inches(11.3), Inches(1.2))
    tf13 = tb13.text_frame
    p13 = tf13.paragraphs[0]
    p13.text = "Conclusion & Project Deliverables"
    p13.font.size = Pt(36)
    p13.font.bold = True
    p13.font.color.rgb = WHITE

    p13_sub = tf13.add_paragraph()
    p13_sub.text = "A fully realized, tested, and documented academic API Gateway implementation."
    p13_sub.font.size = Pt(16)
    p13_sub.font.color.rgb = RGBColor(203, 213, 225)
    p13_sub.space_before = Pt(8)

    deliverables = [
        ("Runnable Codebase", "Laravel 11 + MySQL Modular Monolith with 31 registered routes under /api/v1."),
        ("Postman Collection", "Ready-to-import CampusConnect.postman_collection.json with token tests."),
        ("OpenAPI 3.0 Spec", "openapi.yaml machine-readable documentation for automated client generation."),
        ("Academic Documentation", "Seven comprehensive markdown research artifacts (docs/01- to 07-).")
    ]

    for i, (title, desc) in enumerate(deliverables):
        col = i % 2
        row = i // 2
        l = Inches(1.0 + col * 5.8)
        t = Inches(3.2 + row * 1.8)
        add_card(s13, l, t, Inches(5.4), Inches(1.5), RGBColor(30, 41, 59), RGBColor(51, 65, 85))
        tb = s13.shapes.add_textbox(l + Inches(0.2), t + Inches(0.15), Inches(5.0), Inches(1.2))
        tf = tb.text_frame
        tf.word_wrap = True
        p = tf.paragraphs[0]
        p.text = "✔ " + title
        p.font.size = Pt(14)
        p.font.bold = True
        p.font.color.rgb = ACCENT_LIGHT
        p_d = tf.add_paragraph()
        p_d.text = desc
        p_d.font.size = Pt(11)
        p_d.font.color.rgb = RGBColor(226, 232, 240)
        p_d.space_before = Pt(4)

    output_path = "CampusConnect_Presentation.pptx"
    prs.save(output_path)
    print(f"Presentation successfully saved to {output_path}")

if __name__ == "__main__":
    create_presentation()
