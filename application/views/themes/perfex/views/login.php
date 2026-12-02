<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!-- Ambient Colorful Glowing Orbs -->
<div class="client-ambient-glow client-glow-indigo"></div>
<div class="client-ambient-glow client-glow-amber"></div>
<div class="client-ambient-glow client-glow-pink"></div>
<div class="client-ambient-glow client-glow-cyan"></div>

<div class="client-auth-wrapper">
    <div class="client-auth-card">
        <!-- Colorful Aurora Top Accent -->
        <div class="client-auth-accent"></div>

        <!-- Company Logo -->
        <div class="client-auth-logo">
            <?php get_dark_company_logo(); ?>
        </div>

        <!-- Client Portal Pill Badge -->
        <div class="client-portal-badge-wrap">
            <span class="client-portal-badge">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                CLIENT PORTAL
            </span>
        </div>

        <!-- Heading & Subtitle -->
        <h1 class="client-auth-title">
            <?php
            echo _l(get_option('allow_registration') == 1 ? 'clients_login_heading_register' : 'clients_login_heading_no_register');
            ?>
        </h1>
        <p class="client-auth-subtitle">
            Sign in to view your projects, invoices, support tickets, and documents.
        </p>

        <?php echo form_open($this->uri->uri_string(), ['class' => 'login-form']); ?>
        <?php hooks()->do_action('clients_login_form_start'); ?>

        

        <!-- Email Input -->
        <div class="form-group">
            <label for="email" class="client-auth-label"><?php echo _l('clients_login_email'); ?></label>
            <div class="client-input-wrap">
                <span class="client-input-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                </span>
                <input type="text" autofocus="true" class="form-control client-auth-input" name="email" id="email" placeholder="you@example.com">
            </div>
            <?php echo form_error('email'); ?>
        </div>

        <!-- Password Input -->
        <div class="form-group">
            <label for="password" class="client-auth-label"><?php echo _l('clients_login_password'); ?></label>
            <div class="client-input-wrap">
                <span class="client-input-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </span>
                <input type="password" class="form-control client-auth-input" name="password" id="password" placeholder="••••••••">
                <button type="button" class="client-toggle-pwd" onclick="toggleClientPassword()" aria-label="Toggle password visibility">
                    <svg id="client-eye-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </button>
            </div>
            <?php echo form_error('password'); ?>
        </div>

        <?php if (show_recaptcha_in_customers_area()) { ?>
        <div class="g-recaptcha tw-mb-4" data-sitekey="<?php echo get_option('recaptcha_site_key'); ?>"></div>
        <?php echo form_error('g-recaptcha-response'); ?>
        <?php } ?>

        <!-- Remember Me & TLS Secured -->
        <div class="client-options-row">
            <div class="checkbox">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">
                    <?php echo _l('clients_login_remember'); ?>
                </label>
            </div>
            <span class="client-tls-pill">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                TLS Secured
            </span>
        </div>

        <!-- Submit & Register Buttons -->
        <div class="form-group tw-mb-0">
            <button type="submit" class="btn client-auth-submit-btn">
                <span><?php echo _l('clients_login_login_string'); ?></span>
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </button>
            <?php if (get_option('allow_registration') == 1) { ?>
            <a href="<?php echo site_url('authentication/register'); ?>" class="btn client-auth-register-btn">
                <span><?php echo _l('clients_register_string'); ?></span>
            </a>
            <?php } ?>
        </div>

        <!-- Forgot Password -->
        <div class="client-fp-wrap">
            <a href="<?php echo site_url('authentication/forgot_password'); ?>" class="client-fp-link">
                <?php echo _l('customer_forgot_password'); ?>
            </a>
        </div>

        <?php hooks()->do_action('clients_login_form_end'); ?>
        <?php echo form_close(); ?>
    </div>

    <!-- Security Note -->
    <div class="client-auth-security-note">
        <span class="client-ssl-pill">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-3zm-2 16l-4-4 1.41-1.41L10 15.17l6.59-6.59L18 10l-8 8z"/>
            </svg>
            256-Bit SSL Encrypted Client Portal
        </span>
    </div>
</div>

<script>
function toggleClientPassword() {
    var pwd = document.getElementById('password');
    var eye = document.getElementById('client-eye-icon');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        eye.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
    } else {
        pwd.type = 'password';
        eye.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
    }
}
</script>
