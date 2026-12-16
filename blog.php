<?php require_once( 'couch/cms.php' ); ?>
<cms:template title='Blog' clonable='1'>

    <cms:editable name='featured_image' label='Featured Image' desc='Shown on the blog list and at the top of the post. Recommended: 1200 x 700 px.' show_preview='1' preview_height='150' type='image' />
    <cms:editable name='post_category' label='Category' desc='e.g. BIM, Engineering, Sourcing' type='text' />
    <cms:editable name='post_author' label='Author' type='text' />
    <cms:editable name='post_summary' label='Short Summary' desc='1-2 sentences shown on the blog list.' type='textarea' height='100' />
    <cms:editable name='post_content' label='Content' type='richtext' />
    <cms:editable name='meta_description' label='SEO Description' desc='Up to 160 characters. Do not use double quotes.' type='textarea' height='80' />

</cms:template>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="index, follow, max-image-preview:large" />
    <cms:if k_is_page >
        <title><cms:show k_page_title /> - Ameinar</title>
        <link rel="canonical" href="<cms:show k_page_link />" />
        <meta property="og:type" content="article" />
        <meta property="og:title" content="<cms:show k_page_title />" />
        <meta property="og:url" content="<cms:show k_page_link />" />
        <cms:if meta_description >
            <meta name="description" content="<cms:show meta_description />" />
            <meta property="og:description" content="<cms:show meta_description />" />
        </cms:if>
        <cms:if featured_image >
            <meta property="og:image" content="<cms:show featured_image />" />
        </cms:if>
    <cms:else />
        <title>Blog - Ameinar</title>
        <link rel="canonical" href="<cms:show k_page_link />" />
        <meta name="description" content="News, insights and updates from Ameinar on BIM, engineering and global sourcing." />
        <meta property="og:title" content="Blog - Ameinar" />
        <meta property="og:type" content="website" />
    </cms:if>
    <meta property="og:site_name" content="Ameinar" />

    <cms:embed 'blog-head.html' />
</head>

<body class="wp-singular page custom-background wp-custom-logo wp-theme-goat wide has-go-to-top elementor-default elementor-template-full-width ameinar-blog">

<cms:embed 'blog-header.html' />

                <!-- ** Breadcrumb ** -->
                <section class="main-title-section-wrapper dark-bg-breadcrumb aligncenter">
                    <div class="main-title-section-container">
                        <div class="container">
                            <cms:if k_is_page >
                                <div class="main-title-section"><h1><cms:show k_page_title /></h1></div>
                                <div class="breadcrumb"><a href="index.html">Home</a><span class="breadcrumb-default-delimiter"></span><a href="<cms:link 'blog.php' />">Blog</a><span class="breadcrumb-default-delimiter"></span><span class="current"><cms:show k_page_title /></span></div>
                            <cms:else />
                                <div class="main-title-section"><h1>Blog</h1></div>
                                <div class="breadcrumb"><a href="index.html">Home</a><span class="breadcrumb-default-delimiter"></span><span class="current">Blog</span></div>
                            </cms:if>
                        </div>
                    </div>
                    <div class="main-title-section-bg"></div>
                </section>
                <!-- ** Breadcrumb End ** -->

            </div><!-- ** Header Wrapper - End ** -->

            <!-- **Main** -->
            <div id="main">
                <div class="wdt-elementor-container-fluid">
                    <div class="ameinar-blog-wrap">

<cms:if k_is_page >

    <!-- ===================== SINGLE POST ===================== -->
    <article class="ameinar-post">
        <cms:if featured_image >
            <img class="ameinar-post-cover" src="<cms:show featured_image />" alt="<cms:show k_page_title />" />
        </cms:if>

        <div class="ameinar-post-meta">
            <span><cms:date k_page_date format='d M Y' /></span>
            <cms:if post_category ><span class="ameinar-tag"><cms:show post_category /></span></cms:if>
            <cms:if post_author ><span>By <cms:show post_author /></span></cms:if>
        </div>

        <div class="ameinar-post-body">
            <cms:show post_content />
        </div>

        <p class="ameinar-post-back"><a href="<cms:link 'blog.php' />">&larr; Back to all posts</a></p>
    </article>

<cms:else />

    <!-- ===================== BLOG LIST ===================== -->
    <!-- Couch's default page stands for blog.php itself and cannot be deleted, so leave it out of the list -->
    <cms:set default_id='0' scope='global' />
    <cms:pages masterpage='blog.php' is_master='1' limit='1' >
        <cms:set default_id=k_page_id scope='global' />
    </cms:pages>

    <cms:pages masterpage='blog.php' id="NOT <cms:show default_id />" limit='9' paginate='1' >

        <cms:if k_paginated_top >
            <div class="ameinar-blog-grid">
        </cms:if>

        <article class="ameinar-card">
            <a class="ameinar-card-img" href="<cms:show k_page_link />">
                <cms:if featured_image >
                    <img src="<cms:show featured_image />" alt="<cms:show k_page_title />" loading="lazy" />
                <cms:else />
                    <span class="ameinar-card-noimg"></span>
                </cms:if>
            </a>
            <div class="ameinar-card-body">
                <div class="ameinar-post-meta">
                    <span><cms:date k_page_date format='d M Y' /></span>
                    <cms:if post_category ><span class="ameinar-tag"><cms:show post_category /></span></cms:if>
                </div>
                <h3><a href="<cms:show k_page_link />"><cms:show k_page_title /></a></h3>
                <cms:if post_summary ><p><cms:show post_summary /></p></cms:if>
                <a class="ameinar-readmore" href="<cms:show k_page_link />">Read more &rarr;</a>
            </div>
        </article>

        <cms:if k_paginated_bottom >
            </div>
            <div class="ameinar-pagination"><cms:paginator /></div>
        </cms:if>

        <cms:no_results>
            <p class="ameinar-empty">No blog posts yet. Please check back soon.</p>
        </cms:no_results>

    </cms:pages>

</cms:if>

                    </div>
                </div>
            </div><!-- **Main - End ** -->

            <!-- **Footer** -->
<cms:embed 'blog-footer.html' />
</body>
</html>
<?php COUCH::invoke(); ?>
