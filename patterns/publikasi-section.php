<?php
/**
 * Title: Publikasi Terbaru Section
 * Slug: ipk-theme/publikasi-section
 * Categories: featured
 * Description: Menampilkan 3 publikasi terbaru dengan badge tipe dokumen
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"5rem","bottom":"5rem"}}},"backgroundColor":"light-gray","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-light-gray-background-color has-background" style="padding-top:5rem;padding-bottom:5rem">
    
    <!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignwide">
        
        <!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"1rem"}}}} -->
        <h2 class="wp-block-heading has-text-align-center" style="margin-bottom:1rem">Publikasi Terbaru</h2>
        <!-- /wp:heading -->
        
        <!-- wp:paragraph {"align":"center","textColor":"text-secondary","style":{"spacing":{"margin":{"bottom":"3rem"}}}} -->
        <p class="has-text-align-center has-text-secondary-color has-text-color" style="margin-bottom:3rem">
            Esai, critical review, dan studi kasus dari para ahli pendidikan
        </p>
        <!-- /wp:paragraph -->
        
        <!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"publikasi","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"align":"wide"} -->
        <div class="wp-block-query alignwide">
            
            <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
                
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}},"border":{"radius":"8px"}},"backgroundColor":"white","className":"publikasi-card animate-on-scroll","layout":{"type":"constrained"}} -->
                <div class="wp-block-group publikasi-card animate-on-scroll has-white-background-color has-background" style="border-radius:8px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
                    
                    <!-- wp:group {"style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
                        
                        <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":{"top":"8px","right":"8px"}}}} /-->
                        
                        <!-- wp:html -->
                        <div class="publikasi-badge-wrapper" style="position: relative; margin-top: -2rem; padding: 0 1.5rem;">
                            <?php 
                            $terms = get_the_terms(get_the_ID(), 'tipe_publikasi');
                            if ($terms && !is_wp_error($terms)) {
                                $term = $terms[0];
                                $badge_colors = [
                                    'esai' => '#F85606',
                                    'critical-review' => '#0F2C59',
                                    'studi-kasus' => '#2ECC71'
                                ];
                                $color = $badge_colors[$term->slug] ?? '#6C757D';
                                ?>
                                <span class="publikasi-badge" style="
                                    display: inline-block;
                                    padding: 0.5rem 1rem;
                                    background-color: <?php echo $color; ?>;
                                    color: white;
                                    border-radius: 6px;
                                    font-size: 12px;
                                    font-weight: 700;
                                    text-transform: uppercase;
                                    letter-spacing: 0.5px;
                                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                                ">
                                    <i class="fas fa-file-alt"></i> <?php echo esc_html($term->name); ?>
                                </span>
                                <?php
                            }
                            ?>
                        </div>
                        <!-- /wp:html -->
                        
                    </div>
                    <!-- /wp:group -->
                    
                    <!-- wp:group {"style":{"spacing":{"padding":{"top":"1rem","right":"1.5rem","bottom":"1.5rem","left":"1.5rem"}}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group" style="padding-top:1rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
                        
                        <!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"},"style":{"spacing":{"margin":{"bottom":"0.75rem"},"blockGap":"0.5rem"}}} -->
                        <div class="wp-block-group" style="margin-bottom:0.75rem">
                            
                            <!-- wp:post-date {"format":"M j, Y","fontSize":"small","textColor":"text-secondary"} /-->
                            
                            <!-- wp:post-author {"showAvatar":false,"showBio":false,"fontSize":"small","textColor":"text-secondary"} /-->
                            
                        </div>
                        <!-- /wp:group -->
                        
                        <!-- wp:post-title {"isLink":true,"style":{"spacing":{"margin":{"top":"0","bottom":"0.75rem"}},"typography":{"lineHeight":"1.3"}},"fontSize":"x-large"} /-->
                        
                        <!-- wp:post-excerpt {"moreText":"","excerptLength":25,"style":{"spacing":{"margin":{"bottom":"1.25rem"}}},"textColor":"text-secondary","fontSize":"medium"} /-->
                        
                        <!-- wp:separator {"style":{"spacing":{"margin":{"top":"1.25rem","bottom":"1.25rem"}}},"backgroundColor":"light-gray","className":"is-style-default"} -->
                        <hr class="wp-block-separator has-text-color has-light-gray-color has-alpha-channel-opacity has-light-gray-background-color has-background is-style-default" style="margin-top:1.25rem;margin-bottom:1.25rem"/>
                        <!-- /wp:separator -->
                        
                        <!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
                        <div class="wp-block-group">
                            
                            <!-- wp:read-more {"content":"Baca Lengkap →","style":{"typography":{"fontWeight":"600"}},"textColor":"accent","fontSize":"medium"} /-->
                            
                            <!-- wp:html -->
                            <div class="publikasi-meta">
                                <span class="views-count" style="display: flex; align-items: center; gap: 0.25rem; color: #6C757D; font-size: 14px;">
                                    <i class="far fa-eye"></i>
                                    <?php 
                                    $views = get_post_meta(get_the_ID(), '_post_views_count', true);
                                    echo $views ? number_format($views) : '0';
                                    ?>
                                </span>
                            </div>
                            <!-- /wp:html -->
                            
                        </div>
                        <!-- /wp:group -->
                        
                    </div>
                    <!-- /wp:group -->
                    
                </div>
                <!-- /wp:group -->
                
            <!-- /wp:post-template -->
            
        </div>
        <!-- /wp:query -->
        
        <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"3rem"}}}} -->
        <div class="wp-block-buttons" style="margin-top:3rem">
            <!-- wp:button {"backgroundColor":"accent","className":"is-style-fill"} -->
            <div class="wp-block-button is-style-fill">
                <a class="wp-block-button__link has-accent-background-color has-background wp-element-button" href="/publikasi">Lihat Semua Publikasi</a>
            </div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
        
    </div>
    <!-- /wp:group -->
    
</div>
<!-- /wp:group -->

<!-- wp:html -->
<style>
    .publikasi-card {
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        border: 1px solid #e5e5e5;
    }
    
    .publikasi-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        border-color: #F85606;
    }
    
    .publikasi-card:hover .publikasi-badge {
        transform: scale(1.05);
    }
    
    .publikasi-badge {
        transition: transform 0.3s ease;
    }
    
    .publikasi-meta {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .views-count {
        white-space: nowrap;
    }
    
    /* Animation */
    .animate-on-scroll {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease-out;
    }
    
    .animate-on-scroll.animated {
        opacity: 1;
        transform: translateY(0);
    }
    
    /* Staggered animation */
    .animate-on-scroll:nth-child(1) {
        transition-delay: 0.1s;
    }
    
    .animate-on-scroll:nth-child(2) {
        transition-delay: 0.2s;
    }
    
    .animate-on-scroll:nth-child(3) {
        transition-delay: 0.3s;
    }
</style>
<!-- /wp:html -->