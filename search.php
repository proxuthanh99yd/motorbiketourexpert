<?php
/**
 * Template Name: Search-Page
 */
wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array(), '1.0.13', 'all');
?>

<?php get_header(); ?>


<?php
if (isset($_GET['data'])) {
    $search_text = $_GET['data'];
}
?>

<style>
    #post-list {
        display: grid;
		grid-template-columns: repeat(3, minmax(0, 1fr));
		gap: 1.5rem;
		padding: 6.25rem 6.25rem 4rem
    }
	.custom-pagination{
		display: flex;
		justify-content: center;
		gap: 0.5rem;
		padding-bottom: 5rem;
	}
	.custom-pagination>.current, .custom-pagination>a:hover, .custom-pagination>span:hover{
		background-color: #222;
    	border-color: #222;
		color: #fff;
	}
	.custom-pagination>a.next:hover svg path,
	.custom-pagination>a.prev:hover svg path{
		stroke: #fff;
	}
	.custom-pagination>.current, .custom-pagination>a, .custom-pagination>span{
		display: flex;
		justify-content: center;
		align-items: center;
		width: 2rem;
		height: 2rem;
		color: #222;
	}
	.custom-pagination>.current{
		color: #fff;
	}
	.custom-pagination>a,.custom-pagination>span{
		border: unset;
	}
	.text-center li>span, .text-center li>a {
		border-radius: unset !important;
	}
    article {
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		height: 16.375rem;
	}
	.article-inner{
		position: relative;
		padding: 1.5rem;
		width: 100%;
		height: 100%;
		overflow: hidden
	}
	.article-inner:hover a > img {
		transform: scale(1.1)
	}
	.article-inner:hover > img{
		transform: translatex(0);
		z-index: 1
	}
	.article-inner:hover > .background-hover{
		opacity: 1;
		visibility: visible;
		z-index: 3
	}
	.article-inner > img {
		position: absolute;
		bottom: 1.5rem;
		right: 0;
		transform: translatex(-100%);
		transition: all 1.5s;
		z-index: 1;
		left: 0;
		width: 100%
	}
	.article-inner h2 > a {
		position: absolute;
		bottom: 1.5rem;
		color: #fff;
		font-size: .875rem;
		font-style: normal;
		font-weight: 700;
		line-height: 120%;
		letter-spacing: .00875rem;
		z-index: 3;
		overflow: hidden;
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
	}
	.article-inner > a {
		position: absolute;
		top: 0;
		left:0;
		bottom: 0;
		right: 0;
	}
	.article-inner a img {
		width: 100%;
		height: 100%;
		transition: all 0.3s;
		object-fit: cover;
	}
	.post{
		margin-bottom: 0 !important
	}
	.page-numbers.nav-pagination{
		padding-bottom: 6.25rem
	}
	.background-hover{
		background: linear-gradient(180deg, rgba(227, 92, 19, 0.00) 31.5%, #9D3700 100%);
		position: absolute;
		width: 100%;
		height: 100%;
		top: 0;
		left: 0;
		opacity: 0;
		visibility: hidden;
		transition: all 2000ms;
	}
	
	@media screen and (max-width: 768px){
		#post-list {
			grid-template-columns: repeat(1, minmax(0, 1fr));
    		gap: 0.53rem;
			padding: 0rem 4.27rem 8rem;
		}
		.custom-pagination>.current, .custom-pagination>a, .custom-pagination>span{
			width: 6rem;
			height: 6rem;
			font-size: 2.5rem;
		}
		article{
			height: 71.73333rem;
		}
		.article-inner{
   		    padding: 6.4rem;
		}
		
		.article-inner h2 > a{
			font-size: 3.73333rem;
    		letter-spacing: .03733rem;
		}
		.article-inner h2 > a{
			bottom: 6.4rem;
		}
		
	}
</style>

<?php $banner = get_field('banner'); 
	$bg = $banner['background']['url'];
?>
<div class="child-page-banner banner-trigger" style="background-image: url('<?php echo esc_url($bg); ?>')">
    <div class="child-page-banner-overlay"></div>
    <div class="child-page-banner-container">
        <h1 class="child-page-banner-title"><?php echo ($banner['title_heading']); ?></h1>
        <p class="child-page-banner-description"><?php echo ($banner['sub_heading']); ?></p>
    </div>
</div>
<div class="breadcrumb">
    <div class="box-container">
        <span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tours / </a></span>
        <span class="bread-crumb-link">Search Result For: <?php echo $search_text; ?> </span>
    </div>
</div>

<?php
$paged = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : 1;
$query = new WP_Query([
	'post_type' => ['tour-guide','amazing-destination','motor'],
	'posts_per_page' => 9,
	's' => $search_text,
	'paged' => $paged,
]);
if ($query->have_posts()) :
?>
    <div id="post-list">
        <?php while ($query->have_posts()) : $query->the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <div class="article-inner <?php flatsome_blog_article_classes(); ?>">
                    <a class="background-hover" href="<?php the_permalink(); ?>"></a>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <img src="/wp-content/uploads/2023/11/sign-road.svg" alt="icon">
                    <?php if (has_post_thumbnail()) :
                        $image_id = get_post_thumbnail_id();
                        $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', TRUE);
                        $image_src = wp_get_attachment_image_src($image_id, 'large');
                        echo '<a href="' . get_permalink() . '"><img src="' . $image_src[0] . '" alt="' . $image_alt . '"></a>';
                    endif; ?>
                </div>
            </article>
        <?php endwhile;
            wp_reset_postdata();
        ?>
    </div>
    <?php // flatsome_posts_pagination(); ?>
	<div class="custom-pagination">
	<?php
	$big = 999999999; // need an unlikely integer

	echo paginate_links( array(
		'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
		'format' => '?paged=%#%',
		'current' => max( 1, get_query_var('paged') ),
		'total' => $query->max_num_pages,
		'next_text' => '<svg xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none"><path d="M0.527344 9.71434L5.47739 5.00005L0.527344 0.285767" stroke="#9E1F63" stroke-width="0.600003"></path></svg>',
		'prev_text' => '<svg xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none"><path d="M5.47544 0.285767L0.525391 5.00005L5.47544 9.71434" stroke="#9E1F63" stroke-width="0.600003"></path></svg>'
	) );
	?>
</div>

<?php else : ?>
    <?php get_template_part('template-parts/posts/content', 'none'); ?>
<?php endif; ?>

<?php get_footer(); ?>
