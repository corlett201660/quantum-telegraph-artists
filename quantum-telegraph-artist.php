<?php
/**
 * Plugin Name: Quantum Telegraph Artist Portal
 * Description: Shortcodes for the Artist Landing, Worship Sanctuary, Enterprise White-Label, PDF Flyers, and 3-way split submission management.
 * Version: 1.5.1
 * Author: Quantum Telegraph
 */

if ( ! defined( 'ABSPATH' ) ) { exit; } // Exit if accessed directly

/* ==========================================================================
   1. REGISTER CUSTOM POST TYPES FOR SUBMISSIONS (3-WAY SPLIT)
   ========================================================================== */
function qta_register_submission_cpts() {
    
    // 1. Artist Submissions (Default)
    register_post_type('qt_submission', array(
        'labels'              => array(
            'name'               => 'Artist Submissions',
            'singular_name'      => 'Artist Submission',
            'menu_name'          => 'Artists Inq.',
            'all_items'          => 'All Artists',
        ),
        'supports'            => array('title', 'editor'),
        'public'              => true,  
        'publicly_queryable'  => false, 
        'exclude_from_search' => true,  
        'show_in_nav_menus'   => false, 
        'has_archive'         => false, 
        'rewrite'             => false, 
        'show_ui'             => true,  
        'show_in_menu'        => true,  
        'menu_icon'           => 'dashicons-format-audio', 
        'capability_type'     => 'post',
        'map_meta_cap'        => true,  
    ));

    // 2. Enterprise White-Label Inquiries
    register_post_type('qt_ent_submission', array(
        'labels'              => array(
            'name'               => 'Enterprise Inquiries',
            'singular_name'      => 'Enterprise Inquiry',
            'menu_name'          => 'Enterprise Inq.',
            'all_items'          => 'All Enterprise',
        ),
        'supports'            => array('title', 'editor'),
        'public'              => true,  
        'publicly_queryable'  => false, 
        'exclude_from_search' => true,  
        'show_in_nav_menus'   => false, 
        'has_archive'         => false, 
        'rewrite'             => false, 
        'show_ui'             => true,  
        'show_in_menu'        => true,  
        'menu_icon'           => 'dashicons-building', 
        'capability_type'     => 'post',
        'map_meta_cap'        => true,  
    ));

    // 3. Worship / Digital Sanctuary Inquiries
    register_post_type('qt_worship_sub', array(
        'labels'              => array(
            'name'               => 'Worship Ministries',
            'singular_name'      => 'Ministry Inquiry',
            'menu_name'          => 'Worship Inq.',
            'all_items'          => 'All Ministries',
        ),
        'supports'            => array('title', 'editor'),
        'public'              => true,  
        'publicly_queryable'  => false, 
        'exclude_from_search' => true,  
        'show_in_nav_menus'   => false, 
        'has_archive'         => false, 
        'rewrite'             => false, 
        'show_ui'             => true,  
        'show_in_menu'        => true,  
        'menu_icon'           => 'dashicons-heart', 
        'capability_type'     => 'post',
        'map_meta_cap'        => true,  
    ));
}
add_action('init', 'qta_register_submission_cpts');


/* ==========================================================================
   2. ADMIN META BOXES TO VIEW EMAIL AND LINK (FOR ALL CPTS)
   ========================================================================== */
function qta_add_submission_meta_boxes() {
    $screens = array( 'qt_submission', 'qt_ent_submission', 'qt_worship_sub' );
    foreach ( $screens as $screen ) {
        add_meta_box('qta_submission_details', 'Contact Details & Links', 'qta_render_submission_meta_box', $screen, 'normal', 'high');
    }
}
add_action('add_meta_boxes', 'qta_add_submission_meta_boxes');

function qta_render_submission_meta_box($post) {
    $email = get_post_meta($post->ID, '_artist_email', true);
    $link  = get_post_meta($post->ID, '_artist_link', true);
    
    echo '<div style="padding: 10px 0;">';
    echo '<p><strong>Email:</strong> <a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a></p>';
    echo '<p><strong>Link/Portfolio:</strong> <a href="' . esc_url($link) . '" target="_blank">' . esc_url($link) . '</a></p>';
    echo '</div>';
}

/* ==========================================================================
   3. SPLIT ADMIN MENU BADGES (UNPUBLISHED COUNTS)
   ========================================================================== */
function qta_add_submission_menu_bubble() {
    global $menu;
    
    $counts_art = wp_count_posts('qt_submission');
    $pending_art = (isset($counts_art->pending) ? $counts_art->pending : 0) + (isset($counts_art->draft) ? $counts_art->draft : 0);

    $counts_ent = wp_count_posts('qt_ent_submission');
    $pending_ent = (isset($counts_ent->pending) ? $counts_ent->pending : 0) + (isset($counts_ent->draft) ? $counts_ent->draft : 0);

    $counts_wor = wp_count_posts('qt_worship_sub');
    $pending_wor = (isset($counts_wor->pending) ? $counts_wor->pending : 0) + (isset($counts_wor->draft) ? $counts_wor->draft : 0);

    foreach ($menu as $key => $value) {
        if ($menu[$key][2] == 'edit.php?post_type=qt_submission' && $pending_art > 0) {
            $menu[$key][0] .= ' <span class="update-plugins count-' . $pending_art . '"><span class="plugin-count">' . $pending_art . '</span></span>';
        }
        if ($menu[$key][2] == 'edit.php?post_type=qt_ent_submission' && $pending_ent > 0) {
            $menu[$key][0] .= ' <span class="update-plugins count-' . $pending_ent . '"><span class="plugin-count">' . $pending_ent . '</span></span>';
        }
        if ($menu[$key][2] == 'edit.php?post_type=qt_worship_sub' && $pending_wor > 0) {
            $menu[$key][0] .= ' <span class="update-plugins count-' . $pending_wor . '"><span class="plugin-count">' . $pending_wor . '</span></span>';
        }
    }
}
add_action('admin_menu', 'qta_add_submission_menu_bubble');

/* ==========================================================================
   4. FRONTEND PENDING COUNT HELPER
   ========================================================================== */
function qta_get_pending_submission_count($type = 'artist') {
    $post_type = 'qt_submission';
    if ($type === 'enterprise') $post_type = 'qt_ent_submission';
    if ($type === 'worship') $post_type = 'qt_worship_sub';
    
    $counts = wp_count_posts($post_type);
    return (isset($counts->pending) ? $counts->pending : 0) + (isset($counts->draft) ? $counts->draft : 0);
}

/* ==========================================================================
   5. UNIFIED AJAX FORM SUBMISSION HANDLER WITH 3-WAY ROUTING
   ========================================================================== */
function handle_qta_artist_submission() {
    $artist_name  = sanitize_text_field($_POST['artist_name'] ?? '');
    $artist_email = sanitize_email($_POST['artist_email'] ?? '');
    $artist_link  = esc_url_raw($_POST['artist_link'] ?? '');
    $artist_notes = sanitize_textarea_field($_POST['artist_notes'] ?? '');
    
    $submission_type = sanitize_text_field($_POST['submission_type'] ?? 'artist');

    if (empty($artist_name) || empty($artist_email)) {
        wp_send_json_error('Name and Email are required.');
        wp_die();
    }

    // Route to the correct Custom Post Type
    $target_post_type = 'qt_submission'; // Default
    if ($submission_type === 'enterprise') {
        $target_post_type = 'qt_ent_submission';
    } elseif ($submission_type === 'worship') {
        $target_post_type = 'qt_worship_sub';
    }

    $post_data = array(
        'post_title'   => $artist_name . ' - ' . current_time('Y-m-d'),
        'post_content' => $artist_notes,
        'post_status'  => 'pending',
        'post_type'    => $target_post_type,
    );

    $post_id = wp_insert_post($post_data);

    if (is_wp_error($post_id)) {
        wp_send_json_error('Failed to save submission.');
    } else {
        update_post_meta($post_id, '_artist_email', $artist_email);
        update_post_meta($post_id, '_artist_link', $artist_link);
        wp_send_json_success('Submission saved successfully.');
    }
    wp_die();
}
add_action('wp_ajax_quantum_telegraph_artist_submission', 'handle_qta_artist_submission');
add_action('wp_ajax_nopriv_quantum_telegraph_artist_submission', 'handle_qta_artist_submission');


/* ==========================================================================
   6. MAIN SHORTCODE REGISTRATION & ROUTING
   ========================================================================== */
function qta_artist_portal_shortcode($atts) {
    $atts = shortcode_atts(array(
        'view' => 'landing', 
    ), $atts);

    ob_start();

    // Load external libraries
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">';

    switch ($atts['view']) {
        case 'flyer':
            qta_render_flyer_view();
            break;
        case 'worship':
            qta_render_worship_view();
            break;
        case 'worship_flyer':
            qta_render_worship_flyer_view();
            break;
        case 'whitelabel':
            qta_render_whitelabel_view();
            break;
        case 'whitelabel_flyer':
            qta_render_whitelabel_flyer_view();
            break;
        default:
            qta_render_landing_view();
            break;
    }

    return ob_get_clean();
}
add_shortcode('quantum_telegraph', 'qta_artist_portal_shortcode');


/* ==========================================================================
   7. RENDER: ENTERPRISE WHITE-LABEL LANDING VIEW 
   ========================================================================== */
function qta_render_whitelabel_view() {
    ?>
    <style>
        .qt-whitelabel-landing {
            --ent-bg: #f8fafc; --ent-slate: #0f172a; --ent-slate-light: #1e293b; --ent-cyan: #06b6d4; --ent-cyan-hover: #0891b2; --ent-text: #334155; --ent-muted: #64748b;
            background-color: var(--ent-bg); color: var(--ent-text); font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        .qt-whitelabel-landing .font-mono { font-family: monospace !important; text-transform: uppercase; letter-spacing: 1.5px; }
        .qt-whitelabel-landing .hero-section { background-color: var(--ent-slate); color: #ffffff; padding: 100px 0 80px; border-bottom: 4px solid var(--ent-cyan); }
        .qt-whitelabel-landing .text-cyan { color: var(--ent-cyan) !important; }
        .qt-whitelabel-landing .btn-cyan { background-color: var(--ent-cyan); color: #ffffff; font-weight: 700; border: none; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 1px; }
        .qt-whitelabel-landing .btn-cyan:hover { background-color: var(--ent-cyan-hover); color: #ffffff; box-shadow: 0 0 20px rgba(6, 182, 212, 0.4); }
        .qt-whitelabel-landing .feature-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); transition: transform 0.3s ease, border-color 0.3s ease; }
        .qt-whitelabel-landing .feature-card:hover { transform: translateY(-5px); border-color: var(--ent-cyan); }
        .qt-whitelabel-landing .icon-circle { width: 60px; height: 60px; border-radius: 50%; background-color: rgba(6, 182, 212, 0.1); color: var(--ent-cyan); display: inline-flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1.5rem; }
        .qt-whitelabel-landing .form-control { background-color: #ffffff; border: 1px solid #cbd5e1; color: var(--ent-slate); padding: 0.75rem 1rem; }
        .qt-whitelabel-landing .form-control:focus { border-color: var(--ent-cyan); box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15); }
    </style>

    <div class="qt-whitelabel-landing">
        <header class="hero-section text-center">
            <div class="container">
                <span class="badge py-2 px-3 mb-4 font-mono" style="background-color: rgba(6, 182, 212, 0.2); color: #22d3ee; border: 1px solid rgba(6, 182, 212, 0.3);"><i class="fas fa-building me-2"></i> Enterprise Licensing & B2B Solutions</span>
                <h1 class="display-3 fw-bolder mb-4">Own the <span class="text-cyan">Experience.</span></h1>
                <p class="lead w-75 mx-auto mb-5" style="color: #cbd5e1;">Power your brand with our state-of-the-art spatial audio and interactive visual engine. Fully branded, fully localized, and fully yours.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="#enterprise-form" class="btn btn-cyan btn-lg px-5 py-3"><i class="fas fa-rocket me-2"></i> Initialize Setup</a>
                </div>
            </div>
        </header>

        <section class="py-5">
            <div class="container py-4">
                <div class="text-center mb-5">
                    <h2 class="fw-bolder" style="color: var(--ent-slate);">Enterprise Infrastructure</h2>
                    <div class="mx-auto mt-3" style="width: 50px; height: 4px; background-color: var(--ent-cyan);"></div>
                </div>
                <div class="row g-4">
                    <div class="col-md-4"><div class="feature-card p-4 h-100 text-center"><div class="icon-circle"><i class="fas fa-paint-roller"></i></div><h4 class="fw-bold" style="color: var(--ent-slate);">100% Brand Control</h4><p class="text-muted mb-0">Your UI, your domain, your identity. We provide the powerful underlying engine, you provide the destination for your users.</p></div></div>
                    <div class="col-md-4"><div class="feature-card p-4 h-100 text-center"><div class="icon-circle"><i class="fas fa-plug"></i></div><h4 class="fw-bold" style="color: var(--ent-slate);">Turnkey Integration</h4><p class="text-muted mb-0">Ready-to-deploy architecture. Transform your existing audio streams into immersive 3D/VR worlds instantly with zero heavy lifting.</p></div></div>
                    <div class="col-md-4"><div class="feature-card p-4 h-100 text-center"><div class="icon-circle"><i class="fas fa-database"></i></div><h4 class="fw-bold" style="color: var(--ent-slate);">Audience Ownership</h4><p class="text-muted mb-0">Keep your data. Private, localized analytics tracking with zero third-party data harvesting. Your audience remains yours.</p></div></div>
                </div>
            </div>
        </section>

        <section id="enterprise-form" class="py-5" style="background-color: #e2e8f0;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="feature-card p-5">
                            <div class="text-center mb-4 border-bottom pb-4">
                                <h3 class="fw-bolder" style="color: var(--ent-slate);"><i class="fas fa-envelope-open-text text-cyan me-2"></i> Request Consultation</h3>
                                <p class="text-muted mb-2">Tell us about your brand's infrastructure needs.</p>
                                <p class="text-secondary small mb-0 font-mono"><i class="fas fa-building text-cyan me-1"></i> Currently processing <strong><?php echo qta_get_pending_submission_count('enterprise'); ?></strong> enterprise inquiries.</p>
                            </div>
                            
                            <form id="whitelabel-submission-form">
                                <input type="hidden" name="submission_type" value="enterprise">
                                
                                <div class="row g-4">
                                    <div class="col-md-6"><label class="form-label fw-bold" style="color: var(--ent-slate);">Company / Brand Name</label><input type="text" name="artist_name" class="form-control" required placeholder="Organization Name"></div>
                                    <div class="col-md-6"><label class="form-label fw-bold" style="color: var(--ent-slate);">Corporate Email</label><input type="email" name="artist_email" class="form-control" required placeholder="contact@yourbrand.com"></div>
                                    <div class="col-12"><label class="form-label fw-bold" style="color: var(--ent-slate);">Company Website</label><input type="url" name="artist_link" class="form-control" placeholder="https://yourbrand.com" required></div>
                                    <div class="col-12"><label class="form-label fw-bold" style="color: var(--ent-slate);">Project Scope / Integration Needs</label><textarea name="artist_notes" class="form-control" rows="4" placeholder="How do you plan to utilize the spatial audio and visual engine?"></textarea></div>
                                    <div class="col-12 mt-4"><button type="submit" id="ent-submit-btn" class="btn btn-cyan w-100 py-3"><i class="fas fa-paper-plane me-2"></i> Submit Inquiry</button></div>
                                    <div id="ent-form-response" class="col-12 mt-3 text-center fw-bold" style="display: none;"></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.getElementById('whitelabel-submission-form').addEventListener('submit', function(e) {
            e.preventDefault(); 
            const btn = document.getElementById('ent-submit-btn');
            const responseDiv = document.getElementById('ent-form-response');
            const formData = new FormData(this);
            formData.append('action', 'quantum_telegraph_artist_submission');
            btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Sending...';
            const ajaxEndpoint = '<?php echo esc_url(admin_url('admin-ajax.php')); ?>';
            fetch(ajaxEndpoint, { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                responseDiv.style.display = 'block';
                if(data.success) { responseDiv.className = 'col-12 mt-3 text-center fw-bold text-success'; responseDiv.innerHTML = '<i class="fas fa-check-circle me-1"></i> Inquiry received! Our enterprise team will contact you shortly.'; this.reset(); } 
                else { responseDiv.className = 'col-12 mt-3 text-center fw-bold text-danger'; responseDiv.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Submission failed: ' + (data.data || 'Unknown error'); }
            })
            .catch(err => { responseDiv.style.display = 'block'; responseDiv.className = 'col-12 mt-3 text-center fw-bold text-danger'; responseDiv.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Network error. Please try again.'; })
            .finally(() => { btn.disabled = false; btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Submit Inquiry'; });
        });
    </script>
    <?php
}

/* ==========================================================================
   8. RENDER: ENTERPRISE WHITE-LABEL FLYER VIEW
   ========================================================================== */
function qta_render_whitelabel_flyer_view() {
    ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    
    <style>
        .qt-whitelabel-flyer-wrapper { --print-slate: #1e293b; --print-cyan: #06b6d4; --print-dark: #0f172a; background-color: #f1f5f9; display: flex; flex-direction: column; align-items: center; padding: 2rem 0; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .qt-whitelabel-flyer-wrapper .font-mono { font-family: monospace !important; text-transform: uppercase; letter-spacing: 1px; }
        .screen-controls { width: 8.5in; background-color: var(--print-dark); border-radius: 8px; padding: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .flyer-canvas { width: 8.5in; height: 11in; background-color: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2); position: relative; display: flex; flex-direction: column; overflow: hidden; border: 1px solid #cbd5e1; color: var(--print-dark); }
        .flyer-content { padding: 0.6in 0.7in; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .hero-title { font-size: 3rem; font-weight: 900; line-height: 1.1; margin-bottom: 0.5rem; color: var(--print-slate); text-transform: uppercase; }
        .text-cyan { color: var(--print-cyan) !important; } .text-slate { color: var(--print-slate) !important; }
        .feature-box { border: 2px solid #e2e8f0; border-radius: 8px; padding: 1.5rem 1rem; height: 100%; background-color: #f8fafc; }
        .icon-print { font-size: 2.2rem; margin-bottom: 0.8rem; display: block; color: var(--print-slate); }
        .tech-box { background-color: var(--print-slate); color: white; border-radius: 8px; padding: 1.5rem; margin: 1.5rem 0; box-shadow: inset 0 0 0 4px rgba(6, 182, 212, 0.2); }
        .scan-footer { border-top: 2px solid #e2e8f0; padding-top: 1.5rem; margin-top: auto; display: flex; align-items: center; justify-content: space-between; }
        .qr-code-container { width: 130px; height: 130px; border: 2px solid #e2e8f0; padding: 10px; background-color: white; display: flex; align-items: center; justify-content: center; border-radius: 8px; }
    </style>

    <div class="qt-whitelabel-flyer-wrapper">
        <div class="screen-controls text-white">
            <div><span class="font-mono fw-bold text-uppercase"><i class="fas fa-building text-cyan me-2"></i> Enterprise Flyer Generator</span></div>
            <div><button class="btn fw-bold text-white border-0" style="background-color: var(--print-cyan);" onclick="generateWhitelabelPDF()"><i class="fas fa-file-pdf me-1"></i> Download PDF</button></div>
        </div>

        <div class="flyer-canvas" id="whitelabel-flyer-target">
            <div style="height: 15px; background: var(--print-slate); width: 100%; border-bottom: 4px solid var(--print-cyan);"></div>
            <div class="flyer-content">
                <div class="text-center mb-4">
                    <span class="badge py-2 px-3 rounded-0 text-uppercase font-mono text-cyan mb-3" style="background-color: var(--print-slate); letter-spacing: 2px;">Enterprise Licensing & B2B Solutions</span>
                    <h1 class="hero-title">Own the <span class="text-cyan">Experience.</span></h1>
                    <p class="fs-5 text-muted w-100 mx-auto mt-3 fw-bold">Power your brand with our state-of-the-art spatial audio and interactive visual engine. Fully branded, fully yours.</p>
                </div>
                <div class="row g-3 text-center mb-2">
                    <div class="col-4"><div class="feature-box"><i class="fas fa-paint-roller icon-print text-cyan"></i><h5 class="fw-bolder text-slate">100% Brand Control</h5><p class="small text-muted mb-0">Your UI, your domain, your identity. We provide the engine, you provide the destination.</p></div></div>
                    <div class="col-4"><div class="feature-box"><i class="fas fa-plug icon-print"></i><h5 class="fw-bolder text-slate">Turnkey Integration</h5><p class="small text-muted mb-0">Ready-to-deploy architecture. Transform your existing audio streams into immersive 3D/VR worlds instantly.</p></div></div>
                    <div class="col-4"><div class="feature-box"><i class="fas fa-database icon-print text-cyan"></i><h5 class="fw-bolder text-slate">Audience Ownership</h5><p class="small text-muted mb-0">Keep your data. Private, localized analytics tracking with zero third-party data harvesting.</p></div></div>
                </div>
                <div class="tech-box">
                    <h4 class="fw-bolder text-center mb-3 text-uppercase font-mono text-cyan">The Core Technology</h4>
                    <div class="row text-center">
                        <div class="col-6 mb-3"><p class="fw-bold mb-1"><i class="fas fa-vr-cardboard text-cyan me-2"></i> Cross-Platform Autopoiesis</p><p class="small mb-0" style="color: #cbd5e1;">Environments that react to your live audio in real-time across Desktop, Mobile, and WebXR.</p></div>
                        <div class="col-6 mb-3"><p class="fw-bold mb-1"><i class="fas fa-comments text-cyan me-2"></i> Real-Time Collab Hubs</p><p class="small mb-0" style="color: #cbd5e1;">Built-in community engagement tools overlaid directly onto the immersive experience.</p></div>
                        <div class="col-12 mt-2 pt-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;"><p class="small font-mono text-center mb-0 text-cyan">SCALABLE ARCHITECTURE • LOW LATENCY • NATIVE SUPPORT</p></div>
                    </div>
                </div>
                <div class="scan-footer">
                    <div class="pe-4">
                        <h3 class="fw-bolder mb-1 text-slate">UPGRADE YOUR INFRASTRUCTURE</h3>
                        <p class="text-muted mb-2 fw-bold">Scan the code to schedule an enterprise consultation and discover how our white-label solutions can drive your engagement.</p>
                        <p class="font-mono fw-bold text-cyan mb-0 fs-5">QRJOURNAL.ORG/ENTERPRISE</p>
                    </div>
                    <div><div id="whitelabel-qr-code" class="qr-code-container"></div></div>
                </div>
            </div>
            <div style="height: 15px; background-color: var(--print-slate); width: 100%;"></div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            new QRCode(document.getElementById("whitelabel-qr-code"), { text: "https://qrjournal.org/enterprise", width: 110, height: 110, colorDark : "#1e293b", colorLight : "#ffffff", correctLevel : QRCode.CorrectLevel.H });
        });
        function generateWhitelabelPDF() {
            const element = document.getElementById('whitelabel-flyer-target');
            const opt = { margin: 0, filename: 'Quantum-Telegraph-Enterprise-Flyer.pdf', image: { type: 'jpeg', quality: 1.0 }, html2canvas: { scale: 2, useCORS: true, scrollY: 0, scrollX: 0 }, jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' } };
            html2pdf().set(opt).from(element).save();
        }
    </script>
    <?php
}

/* ==========================================================================
   9. RENDER: WORSHIP / SANCTUARY VIEW
   ========================================================================== */
function qta_render_worship_view() {
    ?>
    <style>
        .digital-sanctuary-landing { --s-bg: #050505; --s-bg-alt: #000000; --s-text: #ffffff; --s-text-muted: #adb5bd; --s-primary: #00f2ff; --s-primary-hover: #00c4cc; --s-btn-text: #000000; --s-accent: #ffaa00; --s-glass: rgba(20, 20, 20, 0.85); --s-border: rgba(0, 242, 255, 0.2); --s-shadow: rgba(0, 242, 255, 0.1); --s-icon-bg: rgba(0, 242, 255, 0.1); }
        html[data-theme="light"] .digital-sanctuary-landing, html[data-bs-theme="light"] .digital-sanctuary-landing { --s-bg: #f8f9fa; --s-bg-alt: #e9ecef; --s-text: #212529; --s-text-muted: #6c757d; --s-primary: #008db3; --s-primary-hover: #006b88; --s-btn-text: #ffffff; --s-accent: #d68100; --s-glass: rgba(255, 255, 255, 0.95); --s-border: rgba(0, 141, 179, 0.2); --s-shadow: rgba(0, 0, 0, 0.05); --s-icon-bg: rgba(0, 141, 179, 0.1); }
        .digital-sanctuary-landing { background-color: var(--s-bg); color: var(--s-text); transition: background-color 0.4s ease, color 0.4s ease; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .digital-sanctuary-landing .s-bg-alt { background-color: var(--s-bg-alt); border-color: var(--s-border) !important; }
        .digital-sanctuary-landing .s-text-main { color: var(--s-text); } .digital-sanctuary-landing .s-text-muted { color: var(--s-text-muted); } .digital-sanctuary-landing .s-text-primary { color: var(--s-primary); }
        .digital-sanctuary-landing .text-glow { text-shadow: 0 0 15px var(--s-shadow); }
        .digital-sanctuary-landing .glass-panel { background: var(--s-glass); backdrop-filter: blur(12px); border: 1px solid var(--s-border); border-radius: 16px; transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .digital-sanctuary-landing .glass-panel:hover { transform: translateY(-5px); box-shadow: 0 10px 30px var(--s-shadow); }
        .digital-sanctuary-landing .btn-cyan { background-color: var(--s-primary); color: var(--s-btn-text); font-weight: 700; box-shadow: 0 0 15px var(--s-shadow); border: none; transition: all 0.3s ease; }
        .digital-sanctuary-landing .btn-cyan:hover { background-color: var(--s-primary-hover); color: var(--s-btn-text); box-shadow: 0 0 25px var(--s-shadow); }
        .digital-sanctuary-landing .icon-square { width: 3rem; height: 3rem; border-radius: 0.75rem; display: inline-flex; align-items: center; justify-content: center; background-color: var(--s-icon-bg); color: var(--s-primary); font-size: 1.5rem; margin-bottom: 1rem; }
        .digital-sanctuary-landing .form-control { background-color: var(--s-bg-alt); border: 1px solid var(--s-border); color: var(--s-text); }
        .digital-sanctuary-landing .form-control:focus { border-color: var(--s-primary); box-shadow: 0 0 0 0.25rem var(--s-shadow); background-color: var(--s-bg); color: var(--s-text); }
    </style>

    <div class="digital-sanctuary-landing py-5">
        <div class="container col-xxl-8 px-4 py-5 mb-5 text-center">
            <div class="py-5">
                <span class="badge border py-2 px-3 rounded-pill text-uppercase s-bg-alt s-text-primary" style="letter-spacing: 1px;"><i class="fas fa-church me-2"></i> The Future of Community Worship</span>
                <h1 class="display-4 fw-bolder s-text-main mb-4 mt-3">Elevate Your Worship Experience <br><span class="s-text-primary text-glow">Beyond the Sanctuary</span></h1>
                <div class="col-lg-6 mx-auto">
                    <p class="lead mb-4 s-text-muted">Connect your congregation, empower your worship band, and create a truly immersive spiritual environment—whether they are in the pews or tuning in from home.</p>
                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center mt-4">
                        <a href="#submit-worship-form" class="btn btn-cyan btn-lg px-4 gap-3"><i class="fas fa-broadcast-tower me-2"></i> Start Your Live Broadcast</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container px-4 py-5" id="features">
            <div class="text-center mb-5">
                <h2 class="pb-2 s-text-main fw-bolder">Key Features for Ministries</h2>
                <div class="mx-auto" style="width: 60px; height: 4px; background-color: var(--s-accent); border-radius: 2px;"></div>
            </div>
            <div class="row g-4 py-4 row-cols-1 row-cols-md-2">
                <div class="col"><div class="glass-panel p-4 h-100"><div class="icon-square"><i class="fas fa-satellite-dish"></i></div><h3 class="fs-4 s-text-main fw-bold">Live Spatial Broadcasting</h3><p class="s-text-muted">Stream your worship band's audio in real-time with high-fidelity, synchronized channels. Whether your congregation is listening on their mobile devices or desktop computers, they experience the music exactly as the spirit intended, with zero latency issues.</p></div></div>
                <div class="col"><div class="glass-panel p-4 h-100"><div class="icon-square"><i class="fas fa-vr-cardboard"></i></div><h3 class="fs-4 s-text-main fw-bold">Immersive Visual Environments</h3><p class="s-text-muted">Engage your youth ministry and remote viewers with dynamic, autopoietic visualizers. As your band plays, the environment reacts to the heavy beats and soaring melodies in real-time. Users can experience the worship in standard 2D or step into a fully immersive VR sanctuary.</p></div></div>
                <div class="col"><div class="glass-panel p-4 h-100"><div class="icon-square" style="color: var(--s-accent); background-color: rgba(255, 170, 0, 0.1);"><i class="fas fa-users"></i></div><h3 class="fs-4 s-text-main fw-bold">The Congregation Collab Hub</h3><p class="s-text-muted">Worship is a two-way conversation. Our built-in Collab Hub allows your community to leave real-time prayers, observations, and notes directly tied to specific worship tracks or live streams. It creates a living, breathing archive of your church's spiritual journey.</p></div></div>
                <div class="col"><div class="glass-panel p-4 h-100"><div class="icon-square" style="color: #ff0055; background-color: rgba(255, 0, 85, 0.1);"><i class="fas fa-guitar"></i></div><h3 class="fs-4 s-text-main fw-bold">Direct Support for Your Musicians</h3><p class="s-text-muted">We believe in supporting local talent. Our platform allows you to highlight your church band's original worship tracks and albums, giving your congregation a direct way to support the music ministry through integrated, secure access.</p></div></div>
            </div>
        </div>
        <div class="py-5 mt-5 border-top border-bottom s-bg-alt">
            <div class="container px-4 py-5">
                <h2 class="text-center s-text-main mb-5 fw-bolder">How It Works</h2>
                <div class="row g-4 text-center">
                    <div class="col-md-4"><div class="display-3 s-text-primary fw-bolder mb-3">1</div><h4 class="s-text-main fw-bold">Plug In & Play</h4><p class="s-text-muted">Connect your church's audio feed directly to our broadcasting node.</p></div>
                    <div class="col-md-4"><div class="display-3 text-warning fw-bolder mb-3" style="color: var(--s-accent) !important;">2</div><h4 class="s-text-main fw-bold">Synchronize the Room</h4><p class="s-text-muted">The system automatically generates dynamic visual environments based on the live tempo and frequencies of your worship band.</p></div>
                    <div class="col-md-4"><div class="display-3 fw-bolder mb-3" style="color: #ff0055;">3</div><h4 class="s-text-main fw-bold">Unite the Community</h4><p class="s-text-muted">Your congregation tunes in via your custom portal, interacting with the music and each other in a unified, distraction-free digital space.</p></div>
                </div>
            </div>
        </div>
        <section id="submit-worship-form" class="py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="glass-panel p-5">
                            <div class="text-center mb-4 border-bottom pb-4" style="border-color: var(--s-border) !important;">
                                <h2 class="s-text-primary fw-bolder"><i class="fas fa-church me-2"></i> Initialize Your Digital Sanctuary</h2>
                                <p class="s-text-muted mb-2">Ready to transform your music ministry? Fill out the details below.</p>
                                <p class="text-secondary small mb-0 font-monospace"><i class="fas fa-satellite-dish s-text-primary me-1"></i> Currently processing <strong><?php echo qta_get_pending_submission_count('worship'); ?></strong> ministries pending onboarding.</p>
                            </div>
                            <form id="worship-submission-form">
                                <input type="hidden" name="submission_type" value="worship">
                                
                                <div class="row g-3">
                                    <div class="col-md-6"><label class="form-label fw-bold s-text-main">Worship Band / Ministry Name</label><input type="text" name="artist_name" class="form-control" required placeholder="Name of your church or band"></div>
                                    <div class="col-md-6"><label class="form-label fw-bold s-text-main">Ministry Email Address</label><input type="email" name="artist_email" class="form-control" required placeholder="Where can we reach you?"></div>
                                    <div class="col-12"><label class="form-label fw-bold s-text-main">Streaming Link / Live Feed Example</label><input type="url" name="artist_link" class="form-control" placeholder="YouTube Live, Website, or existing streams" required></div>
                                    <div class="col-12"><label class="form-label fw-bold s-text-main">Ministry Notes</label><textarea name="artist_notes" class="form-control" rows="4" placeholder="Tell us about your congregation's needs and current tech setup."></textarea></div>
                                    <div class="col-12 mt-4"><button type="submit" id="worship-submit-btn" class="btn btn-cyan w-100 py-3"><i class="fas fa-paper-plane me-2"></i> Submit Request</button></div>
                                    <div id="worship-form-response" class="col-12 mt-3 text-center fw-bold" style="display: none;"></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.getElementById('worship-submission-form').addEventListener('submit', function(e) {
            e.preventDefault(); 
            const btn = document.getElementById('worship-submit-btn');
            const responseDiv = document.getElementById('worship-form-response');
            const formData = new FormData(this);
            formData.append('action', 'quantum_telegraph_artist_submission');
            btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Sending...';
            const ajaxEndpoint = '<?php echo esc_url(admin_url('admin-ajax.php')); ?>';
            fetch(ajaxEndpoint, { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                responseDiv.style.display = 'block';
                if(data.success) { responseDiv.className = 'col-12 mt-3 text-center fw-bold text-success'; responseDiv.innerHTML = '<i class="fas fa-check-circle me-1"></i> Request received! We will be in touch soon.'; this.reset(); } 
                else { responseDiv.className = 'col-12 mt-3 text-center fw-bold text-danger'; responseDiv.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Submission failed: ' + (data.data || 'Unknown error'); }
            })
            .catch(err => { responseDiv.style.display = 'block'; responseDiv.className = 'col-12 mt-3 text-center fw-bold text-danger'; responseDiv.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Network error. Please try again.'; })
            .finally(() => { btn.disabled = false; btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Submit Request'; });
        });
    </script>
    <?php
}

/* ==========================================================================
   10. RENDER: WORSHIP FLYER VIEW
   ========================================================================== */
function qta_render_worship_flyer_view() {
    ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    
    <style>
        .qt-worship-flyer-wrapper { --print-cyan: #008db3; --print-gold: #b36b00; --print-dark: #1a1a1a; --print-muted: #666666; background-color: #e9ecef; display: flex; flex-direction: column; align-items: center; padding: 2rem 0; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .qt-worship-flyer-wrapper .font-mono { font-family: monospace !important; text-transform: uppercase; letter-spacing: 1px; }
        .screen-controls { width: 8.5in; background-color: #333; border-radius: 8px; padding: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .flyer-canvas { width: 8.5in; height: 11in; background-color: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2); position: relative; display: flex; flex-direction: column; overflow: hidden; border: 1px solid #ccc; color: var(--print-dark); }
        .flyer-content { padding: 0.6in 0.7in; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .hero-title { font-size: 2.8rem; font-weight: 800; line-height: 1.1; margin-bottom: 0.5rem; }
        .text-cyan { color: var(--print-cyan) !important; } .text-gold { color: var(--print-gold) !important; }
        .feature-box { border: 2px solid #eee; border-radius: 12px; padding: 1.2rem; height: 100%; }
        .icon-print { font-size: 2rem; margin-bottom: 0.5rem; display: block; }
        .how-it-works-box { background-color: #f9f9f9; border-radius: 12px; padding: 1.5rem; margin: 1.5rem 0; border: 1px solid #eee; }
        .scan-footer { border-top: 2px solid #eee; padding-top: 1.5rem; margin-top: auto; display: flex; align-items: center; justify-content: space-between; }
        .qr-code-container { width: 130px; height: 130px; border: 2px solid #eee; padding: 10px; background-color: white; display: flex; align-items: center; justify-content: center; border-radius: 8px; }
    </style>

    <div class="qt-worship-flyer-wrapper">
        <div class="screen-controls text-white">
            <div><span class="font-mono fw-bold text-uppercase"><i class="fas fa-church text-cyan me-2"></i> Ministry Flyer Generator</span></div>
            <div><button class="btn btn-info fw-bold text-white border-0" style="background-color: var(--print-cyan);" onclick="generateWorshipPDF()"><i class="fas fa-file-pdf me-1"></i> Download PDF</button></div>
        </div>

        <div class="flyer-canvas" id="worship-flyer-target">
            <div style="height: 12px; background: linear-gradient(90deg, var(--print-cyan) 0%, var(--print-gold) 100%); width: 100%;"></div>
            <div class="flyer-content">
                <div class="text-center mb-4">
                    <span class="badge border py-2 px-3 rounded-pill text-uppercase font-mono text-cyan mb-3" style="border-color: #eee !important; background-color: #f9f9f9;">The Future of Community Worship</span>
                    <h1 class="hero-title">Elevate Worship <br><span class="text-cyan">Beyond the Sanctuary</span></h1>
                    <p class="fs-5 text-muted w-75 mx-auto mt-3">Connect pews and homes in a unified, immersive spiritual environment powered by spatial audio and reactive visuals.</p>
                </div>
                <div class="row g-3 text-center mb-2">
                    <div class="col-4"><div class="feature-box"><i class="fas fa-satellite-dish icon-print text-cyan"></i><h5 class="fw-bold">Spatial Audio Broadcasting</h5><p class="small text-muted mb-0">High-fidelity, zero-latency streaming that makes remote members feel like they are in the front row.</p></div></div>
                    <div class="col-4"><div class="feature-box"><i class="fas fa-vr-cardboard icon-print text-gold"></i><h5 class="fw-bold">Reactive Visual Sanctuaries</h5><p class="small text-muted mb-0">Dynamic environments (VR & 2D) that react to your worship band in real-time. engaging youth ministries.</p></div></div>
                    <div class="col-4"><div class="feature-box"><i class="fas fa-users icon-print" style="color: #ff0055;"></i><h5 class="fw-bold">Congregation Collab Hub</h5><p class="small text-muted mb-0">Integrated real-time prayer requests, notes, and community observations tied directly to the service.</p></div></div>
                </div>
                <div class="how-it-works-box">
                    <h4 class="fw-bold text-center mb-3 text-uppercase font-mono">Why Initialize a Digital Sanctuary?</h4>
                    <div class="row text-center">
                        <div class="col-4 border-end"><i class="fas fa-heart text-cyan mb-2 fa-lg"></i><p class="small fw-bold mb-0">Unite Remote Members</p><p class="small text-muted mb-0">Bridge the gap for the homebound and distant community.</p></div>
                        <div class="col-4 border-end"><i class="fas fa-bolt text-gold mb-2 fa-lg"></i><p class="small fw-bold mb-0">Engage Next Gen</p><p class="small text-muted mb-0">Utilize cutting-edge immersive tech that resonates with youth.</p></div>
                        <div class="col-4"><i class="fas fa-guitar mb-2 fa-lg" style="color: #ff0055;"></i><p class="small fw-bold mb-0">Support Music Ministry</p><p class="small text-muted mb-0">A professional platform that empowers your worship band.</p></div>
                    </div>
                </div>
                <div class="scan-footer">
                    <div class="pe-4">
                        <h3 class="fw-bolder mb-1">READY TO TRANSFORM YOUR MINISTRY?</h3>
                        <p class="text-muted mb-2">Scan the code to request a demo, view live examples, and see how easy it is to plug your audio feed into the future of worship.</p>
                        <p class="font-mono fw-bold text-cyan mb-0 fs-5">QRJOURNAL.ORG/WORSHIP</p>
                    </div>
                    <div><div id="worship-qr-code" class="qr-code-container"></div></div>
                </div>
            </div>
            <div style="height: 12px; background-color: var(--print-dark); width: 100%;"></div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            new QRCode(document.getElementById("worship-qr-code"), { text: "https://qrjournal.org/worship", width: 110, height: 110, colorDark : "#1a1a1a", colorLight : "#ffffff", correctLevel : QRCode.CorrectLevel.H });
        });
        function generateWorshipPDF() {
            const element = document.getElementById('worship-flyer-target');
            const opt = { margin: 0, filename: 'Digital-Sanctuary-Ministry-Flyer.pdf', image: { type: 'jpeg', quality: 1.0 }, html2canvas: { scale: 2, useCORS: true, scrollY: 0, scrollX: 0 }, jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' } };
            html2pdf().set(opt).from(element).save();
        }
    </script>
    <?php
}

/* ==========================================================================
   11. RENDER: FLYER VIEW (ARTIST)
   ========================================================================== */
function qta_render_flyer_view() {
    ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    
    <style>
        .qt-flyer-wrapper { --print-teal: #006655; --print-dark: #111111; background-color: #e9ecef; display: flex; flex-direction: column; align-items: center; padding: 2rem 0; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .qt-flyer-wrapper h1, .qt-flyer-wrapper h2, .qt-flyer-wrapper h3, .qt-flyer-wrapper h4, .qt-flyer-wrapper .font-mono { font-family: monospace; text-transform: uppercase; letter-spacing: 1px; }
        .screen-controls { width: 8.5in; background-color: var(--print-dark); border-radius: 8px; padding: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .flyer-canvas { width: 8.5in; height: 11in; background-color: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2); position: relative; display: flex; flex-direction: column; overflow: hidden; border: 1px solid #ccc; }
        .flyer-content { padding: 0.5in 0.6in; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .qt-flyer-wrapper .text-teal { color: var(--print-teal) !important; } .qt-flyer-wrapper .border-teal { border-color: var(--print-teal) !important; }
        .hero-title { font-size: 3.2rem; font-weight: 900; line-height: 1; color: var(--print-dark); margin-bottom: 0.2rem; }
        .revenue-box { border: 4px solid var(--print-dark); padding: 1.2rem; text-align: center; margin: 1.2rem 0; background-color: #fff; }
        .revenue-box h2 { font-size: 2rem; font-weight: 900; margin-bottom: 0.4rem; color: var(--print-teal); }
        .step-icon { font-size: 2.2rem; color: var(--print-teal); margin-bottom: 0.4rem; }
        .scan-footer { border-top: 3px dashed #ccc; padding-top: 1rem; display: flex; align-items: center; justify-content: space-between; }
        .qr-code-container { width: 130px; height: 130px; border: 4px solid var(--print-dark); padding: 5px; background-color: white; display: flex; align-items: center; justify-content: center; }
    </style>

    <div class="qt-flyer-wrapper">
        <div class="screen-controls text-white">
            <div><span class="font-mono fw-bold text-uppercase"><i class="fas fa-file-alt text-teal me-2"></i> Flyer Generator</span></div>
            <div><button class="btn btn-success fw-bold border-0" style="background-color: #009980;" onclick="generatePDF()"><i class="fas fa-file-pdf me-1"></i> Download PDF</button></div>
        </div>

        <div class="flyer-canvas" id="flyer-target">
            <div style="height: 15px; background-color: var(--print-teal); width: 100%;"></div>
            <div class="flyer-content">
                <div class="text-center">
                    <p class="font-mono text-teal fw-bold fs-5 mb-2"><i class="fas fa-satellite-dish me-2"></i> Local Community: Ridgecrest, CA</p>
                    <h1 class="hero-title">CALLING ALL</h1><h1 class="hero-title">MUSICIANS</h1>
                    <p class="fs-4 text-secondary mt-3 font-monospace fw-bold">BRING YOUR MUSIC TO LIFE.</p>
                </div>
                <div class="revenue-box">
                    <h2>THE 100% REVENUE PROMISE</h2>
                    <p class="fs-5 text-dark fw-bold mb-0">Share your original music to be transformed into stunning, interactive beatmaps for the cross-platform Quantum Telegraph app. When players discover and purchase your artist station, you keep <span class="text-teal border-bottom border-teal">100% of the net revenue</span>. We believe in supporting your creative journey!</p>
                </div>
                <div class="row text-center mt-2">
                    <div class="col-4"><i class="fas fa-upload step-icon"></i><h4 class="font-mono fs-5 fw-bold text-dark">1. Upload</h4><p class="small text-secondary fw-bold">Share your original audio. We'd love to hear your unique sound!</p></div>
                    <div class="col-4"><i class="fas fa-magic step-icon"></i><h4 class="font-mono fs-5 fw-bold text-dark">2. AI Mapping</h4><p class="small text-secondary fw-bold">Our engine beautifully translates your music into a custom interactive experience.</p></div>
                    <div class="col-4"><i class="fas fa-play step-icon"></i><h4 class="font-mono fs-5 fw-bold text-dark">3. Connect</h4><p class="small text-secondary fw-bold">Players across all devices jump into your track and connect with your music.</p></div>
                </div>
                <div class="scan-footer">
                    <div class="pe-4">
                        <h2 class="font-mono fw-bold text-dark mb-1">READY TO SHARE YOUR SOUND?</h2>
                        <p class="fs-5 text-secondary fw-bold mb-1">Scan the code to join our growing community and submit your tracks today.</p>
                        <p class="font-mono fw-bold text-teal mb-0 fs-5">QRJOURNAL.ORG/ARTISTS</p>
                    </div>
                    <div><div id="local-qr-code" class="qr-code-container"></div></div>
                </div>
            </div>
            <div style="height: 15px; background-color: var(--print-dark); width: 100%;"></div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            new QRCode(document.getElementById("local-qr-code"), { text: "https://qrjournal.org/artists", width: 112, height: 112, colorDark : "#111111", colorLight : "#ffffff", correctLevel : QRCode.CorrectLevel.H });
        });
        function generatePDF() {
            const element = document.getElementById('flyer-target');
            const opt = { margin: 0, filename: 'Quantum-Telegraph-Artist-Flyer.pdf', image: { type: 'jpeg', quality: 1.0 }, html2canvas: { scale: 2, useCORS: true, scrollY: 0, scrollX: 0 }, jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' } };
            html2pdf().set(opt).from(element).save();
        }
    </script>
    <?php
}

/* ==========================================================================
   12. RENDER: LANDING PAGE VIEW (ORIGINAL FORM WITH ROUTING FIELD)
   ========================================================================== */
function qta_render_landing_view() {
    ?>
    <style>
        .qt-landing-wrapper { --cosmic-teal: #009980; --cosmic-bg: #f4f7f6; --cosmic-dark: #212529; --cosmic-purple: #8a2be2; color: var(--cosmic-dark); font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .qt-landing-wrapper h1, .qt-landing-wrapper h2, .qt-landing-wrapper h3, .qt-landing-wrapper h4, .qt-landing-wrapper .font-mono { font-family: monospace; text-transform: uppercase; letter-spacing: 1px; }
        .qt-landing-wrapper .text-teal { color: var(--cosmic-teal) !important; } .qt-landing-wrapper .bg-teal { background-color: var(--cosmic-teal) !important; color: #ffffff !important; }
        .btn-cosmic { background-color: transparent; color: var(--cosmic-teal); border: 2px solid var(--cosmic-teal); font-weight: bold; text-transform: uppercase; letter-spacing: 2px; transition: all 0.3s ease; }
        .btn-cosmic:hover { background-color: var(--cosmic-teal); color: #ffffff; box-shadow: 0 0 15px rgba(0, 153, 128, 0.4); }
        .hero-section { background: linear-gradient(rgba(255, 255, 255, 0.85), rgba(244, 247, 246, 1)), url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=2564&auto=format&fit=crop') center/cover; padding: 120px 0 80px; border-bottom: 1px solid rgba(0, 153, 128, 0.1); }
        .card-cosmic { background: #ffffff; border: 1px solid rgba(0, 0, 0, 0.05); border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .card-cosmic:hover { transform: translateY(-5px); border-color: var(--cosmic-teal); box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08); }
        .revenue-callout { background: linear-gradient(45deg, rgba(0, 153, 128, 0.03), rgba(138, 43, 226, 0.03)); border-left: 4px solid var(--cosmic-teal); border-right: 4px solid var(--cosmic-purple); }
        .qt-landing-wrapper .form-control { background-color: #fcfcfc; border: 1px solid #dee2e6; color: var(--cosmic-dark); }
        .qt-landing-wrapper .form-control:focus { border-color: var(--cosmic-teal); box-shadow: 0 0 0 0.25rem rgba(0, 153, 128, 0.25); background-color: #ffffff; }
    </style>

    <div class="qt-landing-wrapper">
        <header class="hero-section text-center">
            <div class="container">
                <div class="mb-4"><i class="fas fa-satellite-dish fa-3x text-teal mb-3"></i><p class="font-mono text-teal mb-0 fw-bold">Local Community: Ridgecrest, CA</p></div>
                <h1 class="display-3 fw-bold text-dark mb-4">Bring Your Music to <span class="text-teal">Life</span></h1>
                <p class="lead w-75 mx-auto mb-5 text-muted">We are calling all local Ridgecrest musicians, producers, and creators to join a new kind of community. Submit your original music to be transformed into immersive, interactive beatmaps for the cross-platform <strong>Quantum Telegraph</strong> app.</p>
                <a href="#submit-form" class="btn btn-cosmic btn-lg px-5 py-3">Submit Your Tracks</a>
            </div>
        </header>
        <section class="py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card-cosmic revenue-callout p-5 text-center">
                            <i class="fas fa-hand-holding-dollar fa-4x text-teal mb-3"></i><h2 class="text-dark mb-3">The 100% Net Revenue Promise</h2>
                            <p class="fs-5 text-secondary mb-0">We use our engine to turn your track into a beautiful, playable interactive level. If your music is packaged and purchased by players as a dedicated Artist-Specific Station, <strong>you receive 100% of the net revenue</strong>. No hidden fees. Just your art directly funding your future.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-5 bg-white border-top border-bottom">
            <div class="container">
                <h2 class="text-center text-teal mb-3">The Creative Process</h2>
                <div class="row g-4 text-center mt-3">
                    <div class="col-md-4"><div class="card-cosmic p-4 h-100 bg-light"><div class="bg-teal text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 60px; height: 60px;"><i class="fas fa-upload fa-2x"></i></div><h4 class="text-dark font-mono">1. The Upload</h4><p class="text-muted">Share your original, high-quality audio. We'd love to hear your unique sound, whatever the genre!</p></div></div>
                    <div class="col-md-4"><div class="card-cosmic p-4 h-100 bg-light"><div class="bg-teal text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 60px; height: 60px;"><i class="fas fa-magic fa-2x"></i></div><h4 class="text-dark font-mono">2. AI Mapping</h4><p class="text-muted">Our custom engine seamlessly translates your track into a gorgeous, synchronized 3D interactive experience.</p></div></div>
                    <div class="col-md-4"><div class="card-cosmic p-4 h-100 bg-light"><div class="bg-teal text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 60px; height: 60px;"><i class="fas fa-play fa-2x"></i></div><h4 class="text-dark font-mono">3. Connection</h4><p class="text-muted">Players across all devices can jump into your track, connect with your music, and match your beats in real-time.</p></div></div>
                </div>
            </div>
        </section>
        <section id="submit-form" class="py-5 bg-white border-top">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card-cosmic p-5">
                            <div class="text-center mb-4 border-bottom pb-4"><h2 class="text-teal font-mono"><i class="fas fa-music me-2"></i> Artist Submission Form</h2><p class="text-muted mb-2">Ready to share your sound? Fill out the form below.</p><p class="text-secondary small mb-0 font-mono"><i class="fas fa-satellite-dish text-teal me-1"></i> Currently processing <strong><?php echo qta_get_pending_submission_count('artist'); ?></strong> transmissions pending review.</p></div>
                            <form id="artist-submission-form">
                                <input type="hidden" name="submission_type" value="artist">
                                
                                <div class="row g-3">
                                    <div class="col-md-6"><label class="form-label fw-bold text-dark">Artist / Band Name</label><input type="text" name="artist_name" class="form-control" required placeholder="Who are you?"></div>
                                    <div class="col-md-6"><label class="form-label fw-bold text-dark">Email Address</label><input type="email" name="artist_email" class="form-control" required placeholder="Where can we reach you?"></div>
                                    <div class="col-12"><label class="form-label fw-bold text-dark">Portfolio / Streaming Link</label><input type="url" name="artist_link" class="form-control" placeholder="Soundcloud, Spotify, Drive link, etc." required></div>
                                    <div class="col-12"><label class="form-label fw-bold text-dark">Creator Notes</label><textarea name="artist_notes" class="form-control" rows="4" placeholder="What is the mood, tempo, and energy of your music?"></textarea></div>
                                    <div class="col-12 mt-4"><button type="submit" id="submit-btn" class="btn btn-cosmic w-100 py-3"><i class="fas fa-paper-plane me-2"></i> Submit Track</button></div>
                                    <div id="form-response" class="col-12 mt-3 text-center fw-bold" style="display: none;"></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.getElementById('artist-submission-form').addEventListener('submit', function(e) {
            e.preventDefault(); 
            const btn = document.getElementById('submit-btn');
            const responseDiv = document.getElementById('form-response');
            const formData = new FormData(this);
            formData.append('action', 'quantum_telegraph_artist_submission');
            btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Sending...';
            const ajaxEndpoint = '<?php echo esc_url(admin_url('admin-ajax.php')); ?>';
            fetch(ajaxEndpoint, { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                responseDiv.style.display = 'block';
                if(data.success) { responseDiv.className = 'col-12 mt-3 text-center fw-bold text-success'; responseDiv.innerHTML = '<i class="fas fa-check-circle me-1"></i> Submission successful! We will review your music soon.'; this.reset(); } 
                else { responseDiv.className = 'col-12 mt-3 text-center fw-bold text-danger'; responseDiv.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Submission failed: ' + (data.data || 'Unknown error'); }
            })
            .catch(err => { responseDiv.style.display = 'block'; responseDiv.className = 'col-12 mt-3 text-center fw-bold text-danger'; responseDiv.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Network error. Please try again.'; })
            .finally(() => { btn.disabled = false; btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Submit Track'; });
        });
    </script>
    <?php
}
?>
