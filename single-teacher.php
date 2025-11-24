<?php
/**
 * Single Teacher Template - Premium Design
 * 3D Effects, Glassmorphism, Modern UI/UX
 * 
 * @package EducationalDirectory
 * @version 3.1.0
 */

get_header();

while (have_posts()) : the_post();
    
    // Get meta data
    $phone = sanitize_text_field(get_post_meta(get_the_ID(), 'phone', true));
    $phone_attr = $phone ? preg_replace('/[^0-9+]/', '', $phone) : '';
    $email = sanitize_email(get_post_meta(get_the_ID(), 'email', true));
    $website = esc_url(get_post_meta(get_the_ID(), 'website', true));
    $address = sanitize_textarea_field(get_post_meta(get_the_ID(), 'address', true));
    $telegram = sanitize_text_field(get_post_meta(get_the_ID(), 'telegram', true));
    $instagram = sanitize_text_field(get_post_meta(get_the_ID(), 'instagram', true));
    $whatsapp = sanitize_text_field(get_post_meta(get_the_ID(), 'whatsapp', true));
    $whatsapp_attr = $whatsapp ? preg_replace('/[^0-9]/', '', $whatsapp) : '';
    $rating = floatval(get_post_meta(get_the_ID(), 'rating', true));
    $experience = sanitize_text_field(get_post_meta(get_the_ID(), 'experience', true));
    $price = sanitize_text_field(get_post_meta(get_the_ID(), 'price', true));
    
    // Get taxonomies
    $cities = wp_get_post_terms(get_the_ID(), 'city');
    $subjects = wp_get_post_terms(get_the_ID(), 'subject');
    $grades = wp_get_post_terms(get_the_ID(), 'grade');
    
    ?>
    
    <article id="post-<?php the_ID(); ?>" <?php post_class('edu-single-post'); ?>>
        
        <!-- Hero Section -->
        <div class="edu-single-hero edu-hero-teacher">
            <div class="edu-hero-background"></div>
            <div class="edu-hero-overlay"></div>
            <div class="edu-hero-content">
                <div class="edu-hero-badge edu-badge-teacher">
                    <span class="edu-badge-icon">👨‍🏫</span>
                    <span class="edu-badge-text">معلم</span>
                </div>
                
                <h1 class="edu-hero-title"><?php echo esc_html(get_the_title()); ?></h1>
                
                <?php if ($rating > 0): ?>
                    <div class="edu-hero-rating">
                        <?php 
                        $full_stars = floor($rating);
                        $has_half = ($rating - $full_stars) >= 0.5;
                        $empty_stars = 5 - $full_stars - ($has_half ? 1 : 0);
                        
                        for ($i = 0; $i < $full_stars; $i++) {
                            echo '<span class="edu-star edu-star-full">★</span>';
                        }
                        if ($has_half) {
                            echo '<span class="edu-star edu-star-half">★</span>';
                        }
                        for ($i = 0; $i < $empty_stars; $i++) {
                            echo '<span class="edu-star edu-star-empty">☆</span>';
                        }
                        ?>
                        <span class="edu-rating-number"><?php echo esc_html(number_format($rating, 1)); ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if ($experience || $price): ?>
                    <div class="edu-hero-meta">
                        <?php if ($experience): ?>
                            <span class="edu-hero-meta-item">
                                <span class="edu-meta-icon">💼</span>
                                <?php echo esc_html($experience); ?>
                            </span>
                        <?php endif; ?>
                        
                        <?php if ($price): ?>
                            <span class="edu-hero-meta-item">
                                <span class="edu-meta-icon">💰</span>
                                <?php echo esc_html($price); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Main Content Grid -->
        <div class="edu-single-container">
            <div class="edu-single-grid">
                
                <!-- Main Content -->
                <div class="edu-main-content">
                    
                    <!-- Featured Image Card -->
                    <?php if (has_post_thumbnail()): ?>
                        <div class="edu-content-card edu-image-card">
                            <div class="edu-card-glow"></div>
                            <?php the_post_thumbnail('large', array('class' => 'edu-featured-img')); ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Content Card -->
                    <div class="edu-content-card">
                        <div class="edu-card-header">
                            <h2 class="edu-card-title">
                                <span class="edu-title-icon">📖</span>
                                بیوگرافی معلم
                            </h2>
                        </div>
                        <div class="edu-card-body">
                            <?php the_content(); ?>
                        </div>
                    </div>
                    
                    <!-- Subjects Card -->
                    <?php if (!empty($subjects) && !is_wp_error($subjects)): ?>
                        <div class="edu-content-card">
                            <div class="edu-card-header">
                                <h2 class="edu-card-title">
                                    <span class="edu-title-icon">📚</span>
                                    رشته‌های تدریس
                                </h2>
                            </div>
                            <div class="edu-card-body">
                                <div class="edu-tags-grid">
                                    <?php foreach ($subjects as $subject):
                                        $subject_link = get_term_link($subject);
                                        if (is_wp_error($subject_link)) {
                                            continue;
                                        }
                                    ?>
                                        <a href="<?php echo esc_url($subject_link); ?>" class="edu-tag">
                                            <span class="edu-tag-icon">✨</span>
                                            <?php echo esc_html($subject->name); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                </div>
                
                <!-- Sidebar -->
                <aside class="edu-sidebar">
                    
                    <!-- Teacher Info Card -->
                    <?php if ($experience || $price): ?>
                        <div class="edu-sidebar-card edu-card-highlight">
                            <div class="edu-card-header">
                                <h3 class="edu-card-title">
                                    <span class="edu-title-icon">💼</span>
                                    اطلاعات معلم
                                </h3>
                            </div>
                            <div class="edu-card-body">
                                <?php if ($experience): ?>
                                    <div class="edu-info-item">
                                        <span class="edu-info-icon">📅</span>
                                        <div class="edu-info-content">
                                            <span class="edu-info-label">سابقه تدریس</span>
                                            <p class="edu-info-value"><?php echo esc_html($experience); ?></p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($price): ?>
                                    <div class="edu-info-item">
                                        <span class="edu-info-icon">💰</span>
                                        <div class="edu-info-content">
                                            <span class="edu-info-label">شهریه</span>
                                            <p class="edu-info-value"><?php echo esc_html($price); ?></p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Contact Card -->
                    <?php if ($phone || $email || $website || $address): ?>
                        <div class="edu-sidebar-card">
                            <div class="edu-card-header">
                                <h3 class="edu-card-title">
                                    <span class="edu-title-icon">📞</span>
                                    اطلاعات تماس
                                </h3>
                            </div>
                            <div class="edu-card-body">
                                <?php if ($phone): ?>
                                    <div class="edu-contact-item">
                                        <span class="edu-contact-icon">📱</span>
                                        <div class="edu-contact-content">
                                            <span class="edu-contact-label">تلفن</span>
                                            <a href="tel:<?php echo esc_attr($phone_attr); ?>" class="edu-contact-link">
                                                <?php echo esc_html($phone); ?>
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($email): ?>
                                    <div class="edu-contact-item">
                                        <span class="edu-contact-icon">✉️</span>
                                        <div class="edu-contact-content">
                                            <span class="edu-contact-label">ایمیل</span>
                                            <a href="mailto:<?php echo esc_attr($email); ?>" class="edu-contact-link">
                                                <?php echo esc_html($email); ?>
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($website): ?>
                                    <div class="edu-contact-item">
                                        <span class="edu-contact-icon">🌐</span>
                                        <div class="edu-contact-content">
                                            <span class="edu-contact-label">وب‌سایت</span>
                                            <a href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener" class="edu-contact-link">
                                                مشاهده سایت
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($address): ?>
                                    <div class="edu-contact-item">
                                        <span class="edu-contact-icon">📍</span>
                                        <div class="edu-contact-content">
                                            <span class="edu-contact-label">آدرس</span>
                                            <p class="edu-contact-text"><?php echo esc_html($address); ?></p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Social Media Card -->
                    <?php if ($telegram || $instagram || $whatsapp): ?>
                        <div class="edu-sidebar-card">
                            <div class="edu-card-header">
                                <h3 class="edu-card-title">
                                    <span class="edu-title-icon">📱</span>
                                    شبکه‌های اجتماعی
                                </h3>
                            </div>
                            <div class="edu-card-body">
                                <div class="edu-social-links">
                                    <?php if ($telegram):
                                        $telegram_url = (strpos($telegram, 'http') === 0)
                                            ? $telegram
                                            : 'https://t.me/' . ltrim($telegram, '@');
                                    ?>
                                        <a href="<?php echo esc_url($telegram_url); ?>" 
                                           target="_blank" rel="noopener" class="edu-social-btn edu-social-telegram">
                                            <span class="edu-social-icon">📢</span>
                                            <span class="edu-social-text">تلگرام</span>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($instagram):
                                        $instagram_url = (strpos($instagram, 'http') === 0)
                                            ? $instagram
                                            : 'https://instagram.com/' . ltrim($instagram, '@');
                                    ?>
                                        <a href="<?php echo esc_url($instagram_url); ?>" 
                                           target="_blank" rel="noopener" class="edu-social-btn edu-social-instagram">
                                            <span class="edu-social-icon">📸</span>
                                            <span class="edu-social-text">اینستاگرام</span>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($whatsapp_attr): ?>
                                        <a href="https://wa.me/<?php echo esc_attr($whatsapp_attr); ?>" 
                                           target="_blank" rel="noopener" class="edu-social-btn edu-social-whatsapp">
                                            <span class="edu-social-icon">💬</span>
                                            <span class="edu-social-text">واتساپ</span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Grades Card -->
                    <?php if (!empty($grades) && !is_wp_error($grades)): ?>
                        <div class="edu-sidebar-card">
                            <div class="edu-card-header">
                                <h3 class="edu-card-title">
                                    <span class="edu-title-icon">🎯</span>
                                    پایه‌های تدریس
                                </h3>
                            </div>
                            <div class="edu-card-body">
                                <div class="edu-grades-list">
                                    <?php foreach ($grades as $grade): ?>
                                        <div class="edu-grade-item">
                                            <span class="edu-grade-icon">✓</span>
                                            <?php echo esc_html($grade->name); ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                </aside>
                
            </div>
        </div>
        
    </article>
    
    <?php
endwhile;

get_footer();
