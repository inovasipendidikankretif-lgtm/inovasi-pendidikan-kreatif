<?php
/**
 * Title: Berita Terbaru Section
 * Slug: ipk-theme/berita-section
 * Categories: featured
 * Description: Menampilkan 3 berita terbaru dengan grid layout
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"5rem","bottom":"5rem"}}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-background-color has-background" style="padding-top:5rem;padding-bottom:5rem">
    
    <!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignwide">
        
        <!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"1rem"}}}} -->
        <h2 class="wp-block-heading has-text-align-center" style="margin-bottom:1rem">Berita Terbaru</h2>
        <!-- /wp:heading -->
        
        <!-- wp:paragraph {"align":"center","textColor":"text-secondary","style":{"spacing":{"margin":{"bottom":"3rem"}}}} -->
        <p class="has-text-align-center has-text-secondary-color has-text-color" style="margin-bottom:3rem">
            Informasi terkini seputar dunia pendidikan
        </p>
        <!-- /wp:paragraph -->
        
        <!-- wp:query {"queryId":10,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"align":"wide"} -->
        <div class="wp-block-query alignwide">
            
            <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
                
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}},"border":{"radius":"8px"}},"backgroundColor":"white","className":"post-card animate-on-scroll","layout":{"type":"constrained"}} -->
                <div class="wp-block-group post-card animate-on-scroll has-white-background-color has-background" style="border-radius:8px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
                    
                    <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":{"top":"8px","right":"8px"}}}} /-->
                    
                    <!-- wp:group {"style":{"spacing":{"padding":{"top":"1.5rem","right":"1.5rem","bottom":"1.5rem","left":"1.5rem"}}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group" style="padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
                        
                        <!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"},"style":{"spacing":{"margin":{"bottom":"0.75rem"},"blockGap":"0.5rem"}}} -->
                        <div class="wp-block-group" style="margin-bottom:0.75rem">
                            
                            <!-- wp:post-date {"format":"M j, Y","isLink":false,"fontSize":"small","textColor":"text-secondary"} /-->
                            
                            <!-- wp:post-author {"showAvatar":false,"showBio":false,"byline":"","isLink":false,"fontSize":"small","textColor":"text-secondary"} /-->
                            
                        </div>
                        <!-- /wp:group -->
                        
                        <!-- wp:post-title {"isLink":true,"style":{"spacing":{"margin":{"top":"0","bottom":"0.75rem"}},"typography":{"lineHeight":"1.3"}},"fontSize":"x-large"} /-->
                        
                        <!-- wp:post-excerpt {"moreText":"","excerptLength":20,"style":{"spacing":{"margin":{"bottom":"1rem"}}},"textColor":"text-secondary","fontSize":"medium"} /-->
                        
                        <!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
                        <div class="wp-block-group">
                            
                            <!-- wp:read-more {"content":"Baca Selengkapnya →","style":{"typography":{"fontWeight":"600"}},"textColor":"accent","fontSize":"medium"} /-->
                            
                            <!-- wp:html -->
                            <div class="post-meta-footer">
                                <span class="reading-time">
                                    <i class="far fa-clock"></i>
                                    <?php 
                                    $content = get_post_field('post_content', get_the_ID());
                                    $word_count = str_word_count(strip_tags($content));
                                    $reading_time = ceil($word_count / 200);
                                    echo $reading_time . ' min';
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
            <!-- wp:button {"backgroundColor":"primary","className":"is-style-fill"} -->
            <div class="wp-block-button is-style-fill">
                <a class="wp-block-button__link has-primary-background-color has-background wp-element-button" href="/category/berita">Lihat Semua Berita</a>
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
    .post-meta-footer {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #6C757D;
        font-size: 14px;
    }
    
    .reading-time {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .animate-on-scroll {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease-out;
    }
    
    .animate-on-scroll.animated {
        opacity: 1;
        transform: translateY(0);
    }
</style>
<!-- /wp:html -->