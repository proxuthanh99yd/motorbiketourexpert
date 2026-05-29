<?php

/**
 * Template Name: Blog
 * Template Post Type: page
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */
wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array(), '1.0.14', 'all');
// wp_enqueue_style('allBlog', get_stylesheet_directory_uri() . '/assets/css/allBlog.css', array(), '1.0.14', 'all');
// wp_enqueue_style('allTours', get_theme_file_uri() . '/assets/css/allBlog.css');
get_header();
?>
<style>
	#blog-post .nav-pagination>li>a::after{
		content: ""; 
		pointer-events: none;
	}
.child-page-banner-title{
    font-size: 6.89906rem;
}
.child-page-banner-description{
    max-width: 28.4375rem;
    margin-top: 0;
}
.child-page-banner{
    padding-bottom: 2.78rem;
}

.maybe-ydk{
    margin-top: 2.5rem;
}
.maybe-ydk-category-list{
    display: flex;
    flex-wrap: wrap;
}
.maybe-ydk-category-item:not(:last-child){
    margin-right: 0.75rem;
}
.maybe-ydk-category-item{
    flex-shrink: 0;
    padding: 0.5rem 0.75rem;
    border: 1px solid #C5C5C5;
    backdrop-filter: blur(2px); 
    color: #262626;
    font-size: 0.875rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%; /* 1.05rem */
    letter-spacing: 0.00875rem;
    cursor: pointer;
    transition: all 300ms;
}
.maybe-ydk-category-item.active, .maybe-ydk-category-item:hover{
    background: #262626;
    color: #fff;
}
.maybe-ydk-heading{
    display: flex;
    justify-content: space-between;
}
.maybe-ydk-heading h2{
    color: #1A1A1A;
}
.maybe-ydk-heading button{
    padding: 0.62rem 1.65rem;
    background: #F96515;
    color: #FFF;
    border: 0px;
}
.maybe-ydk-list{
    margin-top: 1.75rem;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1.5rem;
}
.maybeYdkSwiper{
    grid-area: 1/1/3/3;
    width: 100%;
}
.maybeYdkSwiper .swiper-slide, .maybe-ydk-item{
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 1.5rem;
}
.maybeYdkSwiper .swiper-slide>img, .maybe-ydk-item>img{
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    object-fit: cover;
}
.maybeYdkSwiper .swiper-slide:before, .maybe-ydk-item:before{
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    object-fit: cover;
    background: linear-gradient(180deg, rgba(0, 0, 0, 0.00) 62.3%, #000 100%);
    z-index: 2;
}
.maybe-ydk-item{
    height: 16.375rem;
    overflow: hidden;
}
.maybeYdkSwiper .maybeYdk-category{
    height: 19.22919rem;
    position: relative;
    z-index: 3;
}
.maybe-ydk-item .maybeYdk-category{
    height: 6.96713rem;
    position: relative;
    z-index: 3;
}
.maybeYdk-category::before{
    content: '';
    position: absolute;
    width: 0.125rem;
    height: 100%;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, #FFF 0.98%, rgba(255, 255, 255, 0.00) 99.32%);
}
.maybeYdk-category>div{
    color: #262626;
    font-family: 'Trip Sans';
    font-size: 0.75rem;
    font-style: normal;
    font-weight: 700;
    line-height: 120%; /* 0.9rem */
    letter-spacing: 0.00375rem;
    padding: 0.25rem 0.38rem;
    background: rgba(255, 255, 255, 0.90);
    backdrop-filter: blur(2px);
    width: fit-content;
	display: flex;
	align-items: center;
}
.maybeYdk-category>div svg{
	margin-right: 0.25rem
}
.maybeYdkSwiper .swiper-slide h3{
    width: 17.125rem;
}
.maybeYdkSwiper .swiper-slide h3, .maybe-ydk-item p{
    color: #FFF;
    font-size: 0.875rem;
    font-style: normal;
    font-weight: 700;
    line-height: 120%; /* 1.05rem */
    letter-spacing: 0.00875rem;
    z-index: 3;
    overflow: hidden;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
}
.maybe-ydk-item-hover{
    background: linear-gradient(180deg, rgba(227, 92, 19, 0.00) 31.5%, #9D3700 100%);
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    opacity: 0;
    visibility: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: end;
    transition: all 300ms;
    padding: 1.5rem;
}
.maybe-ydk-item-hover svg{
    width: 1.25rem;
    height: auto;
    position: relative;
    z-index: 4;
}
.maybe-ydk-item-hover img{
    width: 100%;
    transform: translateX(-100%);
    transition: all 300ms;
}
.maybeYdkSwiper .swiper-slide:hover .maybe-ydk-item-hover, .maybe-ydk-item:hover .maybe-ydk-item-hover{
    opacity: 1;
    visibility: visible;
}
.maybeYdkSwiper .swiper-slide:hover .maybe-ydk-item-hover img, .maybe-ydk-item:hover .maybe-ydk-item-hover img{
    transform: translateX(0);
}
.maybe-ydk-item>img{
    transition: all 300ms;
}
.maybe-ydk-item:hover>img{
    transform: scale(1.1);
}
.maybeYdkSwiper .swiper-button-next:after, .maybeYdkSwiper .swiper-button-prev:after{
    display: none;
}
.maybeYdkSwiper .swiper-button-next, .maybeYdkSwiper .swiper-button-prev{
    width: 3rem;
    height: 3rem;
    border-radius: 50%;
    background: #fff;
    border: 1px solid #262626;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: all 300ms;
}
.maybeYdkSwiper .swiper-button-next{
    right: 1.5rem;
    top: auto;
    bottom: 1.53rem;
    transform: translate(0);
}
.maybeYdkSwiper .swiper-button-prev{
    left: auto;
    right: 8rem;
    top: auto;
    bottom: 1.53rem;
    transform: translate(0);
}
.maybeYdkSwiper .swiper-button-next svg, .maybeYdkSwiper .swiper-button-prev svg{
    width: 1.5rem;
}
.maybeYdkSwiper .swiper-button-next path, .maybeYdkSwiper .swiper-button-prev path{
    transition: all 300ms;
}
.maybeYdkSwiper .swiper-button-next:hover, .maybeYdkSwiper .swiper-button-prev:hover{
    background: #262626;
}
.maybeYdkSwiper .swiper-button-next:hover svg path, .maybeYdkSwiper .swiper-button-prev:hover svg path{
    stroke: #fff;
}
.maybeYdkSwiper .swiper-pagination{
    color: #FFF;
    font-family: 'Trip Sans';
    font-size: 1rem;
    font-style: normal;
    font-weight: 700;
    line-height: 120%; /* 1.2rem */
    letter-spacing: 0.01rem;
    bottom: 2.5rem;
    width: fit-content;
    left: auto;
    right: 5.5rem;
}
.all-blogs-pagination {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
}
.all-blogs-pagination .page {
    background: #fff;
    min-width: 2.5rem;
    height: 2.5rem;
    color: #222;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 0.875rem;
    font-style: normal;
    font-weight: 500;
    line-height: 120%;
    letter-spacing: 0.00875rem;
    transition: all 500ms;
}
.all-blogs-pagination .page.active, .all-blogs-pagination .page:hover {
    background: #222;
    color: #fff;
}

.topDestinationSwiper{
    height: 35.625rem;
    padding-bottom: 2rem !important;
    margin-top: 1.56rem;
}
.topDestinationSwiper .tour-info-thumbs{
    position: absolute;
    opacity: 0;
    top: 1rem;
    left: 1rem;
    transition: all 300ms;
}
.top-destinations{
    margin-top: 6.25rem;
}
.top-destinations-item-picture>img{
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 1;
    transition: all 300ms;
}
.topDestinationSwiper .swiper-slide>div:nth-child(3){
    position: relative;
    z-index: 2;
    width: 100%;
    flex-shrink: 0;
}
.topDestinationSwiper .swiper-slide:hover .top-destinations-item-picture>img{
    transform: scale(1.1);
}
.top-destinations-item-info {
    width: 91.36%;
    margin: 0 auto;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.40);
    position: relative;
}
.top-destinations-item-info p a{
    color: #FFF;
}
.top-destinations-item-info p {
    color: #FFF;
    font-family: 'Trip Sans';
    font-size: 1.25rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%;
    max-width: 75%;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
}
.top-destinations-item-info-destination {
    display: flex;
    align-items: center;
    position: absolute;
    right: 0;
    bottom: 0;
    padding: 0.25rem 0.37rem;
    background: #fff;
}
.top-destinations-item-info-2{
    display: flex;
    width: 91.36%;
    margin: 0 auto;
    margin-top: 1.25rem;
}
.top-destinations-item-info-2>div {
    display: flex;
    align-items: center;
}
.top-destinations-item-info-2>div:not(:first-child){
    margin-left: 2.25rem;
}
.topDestinationSwiper .swiper-slide {
    display: flex;
    align-items: end;
    padding-bottom: 1.72rem;
    overflow: hidden;
}
.top-destinations-item-info-destination span {
    display: inline-block;
    color: #262626;
    font-family: 'Trip Sans';
    font-size: 0.75rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%;
    letter-spacing: 0.00375rem;
    margin-left: 0.25rem;
}
.top-destinations-item-info-2>div>span {
    color: #F1F1F1;
    font-family: 'Trip Sans';
    font-size: 0.875rem;
    font-style: normal;
    font-weight: 700;
    line-height: 120%;
    letter-spacing: 0.00875rem;
    margin-left: 0.5rem;
}
.top-destinations-item-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 0%;
    background: linear-gradient(180deg, rgba(0, 0, 0, 0.00) 0%, rgba(0, 0, 0, 0.15) 36.12%, #000 100%);
    transition: all 300ms;
}
.topDestinationSwiper .swiper-slide:hover .tour-info-thumbs {
    opacity: 1;
}
.topDestinationSwiper .swiper-slide:hover .top-destinations-item-overlay{
    height: 50%;
}
.topDestinationSwiper .tour-info-thumbs>div::before{
    opacity: 0.4;
}
.topDestinationSwiper .tour-info-thumbs>div:hover:before, .topDestinationSwiper .tour-info-thumbs>div.active:before{
    opacity: 1;
}
.topDestinationSwiper .tour-info-thumbs>div {
    width: 7.1rem;
    height: 5.75rem;
}
.topDestinationSwiper .tour-info-thumbs>div:not(:first-child) {
    margin-left: 0.88rem;
}
.topDestinationSwiper .swiper-button-prev{
    left: 4.75rem;
}
.topDestinationSwiper .swiper-button-next{
    right: 4.75rem;
}
.top-destinations-heading{
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 87.5rem;
    margin: 0 auto;
}
.top-destinations-heading>button {
    width: 8.6875rem;
    height: 2.75rem;
    border: 0px;
    margin-top: 1.75rem;
    background: #F96515;
    color: #fff;
}

.topDestinationSwiper .swiper-pagination .swiper-pagination-bullet {
    width: 4.90278rem;
    height: 0.25rem;
    background: #CBCBCB;
    border-radius: 0%;
    opacity: 1;
}
.topDestinationSwiper .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active {
    background: #F96515;
}
.top-destinations .section-title{
    color: #171717;
    text-transform: uppercase;
}

.lets-ride-with-us-slide{
    position: relative;
}
.let-ride-with-us{
    margin-bottom: 6.25rem;
    margin-top: 6.25rem;
}
.let-ride-with-us .section-title{
    text-align: center;
    color: #1A1A1A;
    text-transform: uppercase;
}
.let-ride-with-us-slide{
    margin-top: 2rem;
    position: relative;
}
.letRideSwiper{
    width: 95.5rem;
    padding: 0 4rem !important;
    margin: 0 auto;
    margin-top: 1.5rem;
}
.tourList-slide-info .tour-info-detail-item span{
    color: #454545;
    font-weight: 400;
}
.tourList-slide-info .tour-info-detail-item span.title-item-list  {
    color: #1D1D1D;
    font-weight: 700;
}
.letRideSwiper::after,  .letRideSwiper::before{
    content: '';
    background: #fff;
    width: 3.8rem;
    height: 100%;
    position: absolute;
    top: 0;
    z-index: 2;
}
.letRideSwiper::after{
    right: 0;
}
.letRideSwiper::before{
    left: 0;
}
.maybe-ydk-item p > a {
	color: inherit;
}
@media only screen and (max-width: 767px) {
    .child-page-banner-title{
        font-size: 8.4584rem;
        letter-spacing: 0.08453rem;
    }
    .child-page-banner-description{
        max-width: 91.466667rem;
        margin-top: 3.2rem;
    }
    .maybe-ydk{
        width: 100%;
        margin-top: 4.27rem;
    }
    .maybe-ydk-category-list{
        width: 100%;
        overflow-y: scroll;
        flex-wrap: nowrap;
        padding-left: 4.27rem;
    }
    .maybe-ydk-category-item{
        padding: 2.13rem;
        font-size: 3.2rem;
        letter-spacing: 0.016rem;
        flex-shrink: 0;
    }
    .maybe-ydk-category-item:not(:last-child){
        margin-right: 2.13rem;
    }
	.let-ride-with-us-slide{
		margin-top: 5.33rem;
	}
    .maybe-ydk-list{
        margin-top: 5.33rem;
    }
    .maybe-ydk-list{
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 0.53rem;
    }
    .maybe-ydk-item{
        height: 71.73333rem;
        padding: 6.4rem;
    }
    .maybeYdk-category>div{
        padding: 1.07rem 1.6rem;
        font-size: 3.2rem;
        letter-spacing: 0.016rem;
    }
    .maybe-ydk-item .maybeYdk-category{
        height: 47.05962rem;
    }
    .maybeYdk-category::before{
        width: 0.75rem;
    }
    .maybe-ydk-item p{
        font-size: 3.73333rem;
        letter-spacing: 0.03733rem;
    }
    .all-blogs-pagination .page{
        min-width: 10.66667rem;
        height: 10.66667rem;
        font-size: 3.73333rem;
        letter-spacing: 0.03733rem;
    }
    .all-blogs-pagination{
        margin-top: 6.4rem;
    }

    .top-destinations{
        display: none;
    }
    
    .let-ride-with-us{
        margin-top: 16rem;
        margin-bottom: 16rem;
    }
    .let-ride-with-us .section-title{
        text-align: start;
    }
    .letRideSwiper::after, .letRideSwiper::before{
        display: none;
    }
    .letRideSwiper{
        width: 100%;
        padding-left: 4.27rem !important;
        padding-right: 0 !important;
        padding-bottom: 6rem !important;
    }
    .letRideSwiper .swiper-pagination{
        top: auto !important;
        bottom: 0;
        width: 43.46667rem !important;
        left: 50% !important;
        transform: translateX(-50%);
    }
    .tourList-slide-info-img-hover {
        width: calc((100% - 4.27rem) / 1.2);
        height: calc(100% - 18.8rem);
        bottom: 18.8rem;
    }
    .letRideSwiper .swiper-pagination-progressbar .swiper-pagination-progressbar-fill {
        background: #262626;
    }
	.child-page-banner{
		padding-bottom: 4.27rem;
	}
	.tour-item-btn .book-tour-btn-g {
		font-size: 3.73333rem;
		line-height: 1.2;
	}
	.tour-item-btn .btn-global a {
		color: #262626;
	}
}
.maybe-ydk-list{
	position: relative;
}
	#blog-post{
		position: relative;
	}
.loader {
		position: absolute;
		z-index: 12;
		display: none;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		background-color: rgba(255, 255, 255, 0.6);
	    backdrop-filter: blur(2px);
	}

.loading {
		font-size: 10px;
		width: 1em;
		height: 1em;
		border-radius: 50%;
		position: absolute;
		text-indent: -9999em;
		animation: mulShdSpin 1.1s infinite ease;
		transform: translateZ(0);
		top: 50%;
		left: 50%;

	}

	@keyframes mulShdSpin {
	0%, 100% {
		box-shadow: 0em -2.6em 0em 0em #ff9900, 1.8em -1.8em 0 0em rgba(255, 153, 0, 0.2), 2.5em 0em 0 0em rgba(255, 153, 0, 0.2), 1.75em 1.75em 0 0em rgba(255, 153, 0, 0.2), 0em 2.5em 0 0em rgba(255, 153, 0, 0.2), -1.8em 1.8em 0 0em rgba(255, 153, 0, 0.2), -2.6em 0em 0 0em rgba(255, 153, 0, 0.5), -1.8em -1.8em 0 0em rgba(255, 153, 0, 0.7);
	}
	12.5% {
		box-shadow: 0em -2.6em 0em 0em rgba(255, 153, 0, 0.7), 1.8em -1.8em 0 0em #ff9900, 2.5em 0em 0 0em rgba(255, 153, 0, 0.2), 1.75em 1.75em 0 0em rgba(255, 153, 0, 0.2), 0em 2.5em 0 0em rgba(255, 153, 0, 0.2), -1.8em 1.8em 0 0em rgba(255, 153, 0, 0.2), -2.6em 0em 0 0em rgba(255, 153, 0, 0.2), -1.8em -1.8em 0 0em rgba(255, 153, 0, 0.5);
	}
	25% {
		box-shadow: 0em -2.6em 0em 0em rgba(255, 153, 0, 0.5), 1.8em -1.8em 0 0em rgba(255, 153, 0, 0.7), 2.5em 0em 0 0em #ff9900, 1.75em 1.75em 0 0em rgba(255, 153, 0, 0.2), 0em 2.5em 0 0em rgba(255, 153, 0, 0.2), -1.8em 1.8em 0 0em rgba(255, 153, 0, 0.2), -2.6em 0em 0 0em rgba(255, 153, 0, 0.2), -1.8em -1.8em 0 0em rgba(255, 153, 0, 0.2);
	}
	37.5% {
		box-shadow: 0em -2.6em 0em 0em rgba(255, 153, 0, 0.2), 1.8em -1.8em 0 0em rgba(255, 153, 0, 0.5), 2.5em 0em 0 0em rgba(255, 153, 0, 0.7), 1.75em 1.75em 0 0em #ff9900, 0em 2.5em 0 0em rgba(255, 153, 0, 0.2), -1.8em 1.8em 0 0em rgba(255, 153, 0, 0.2), -2.6em 0em 0 0em rgba(255, 153, 0, 0.2), -1.8em -1.8em 0 0em rgba(255, 153, 0, 0.2);
	}
	50% {
		box-shadow: 0em -2.6em 0em 0em rgba(255, 153, 0, 0.2), 1.8em -1.8em 0 0em rgba(255, 153, 0, 0.2), 2.5em 0em 0 0em rgba(255, 153, 0, 0.5), 1.75em 1.75em 0 0em rgba(255, 153, 0, 0.7), 0em 2.5em 0 0em #ff9900, -1.8em 1.8em 0 0em rgba(255, 153, 0, 0.2), -2.6em 0em 0 0em rgba(255, 153, 0, 0.2), -1.8em -1.8em 0 0em rgba(255, 153, 0, 0.2);
	}
}
	
	.letRideSwiper .swiper-slide{
		border: 1px solid transparent;
		transition: border 0.4s;
	}
	.letRideSwiper .swiper-slide:hover{
		border: 1px solid #000;
	}
	@media screen and (min-width: 768px) and (max-width: 1023px){
		.bread-crumb-text,
		.bread-crumb-link,
		.maybe-ydk-category-item,
		.nav-pagination>li>a, .nav-pagination>li>span{
			font-size: 1.3rem;
		}
		
		
	}
	@media screen and (max-width:767px){
		.nav-pagination>li>a, .nav-pagination>li>span{
			font-size: 3.73333rem;
		}
		.tour-item-btn>button:nth-last-child(2){
			background: #f96515;
		}
		#blog-post .text-center{
			width: 100% !important;
		}
	}
	.swiper-pagination-bullet:only-child{
		display: block !important;
	}
	.swiper-pagination-lock{
		display: flex !important;
		justify-content: center;
	}
	.overlay-blogItem {
		position: absolute;
		z-index: 4;
		width: 100%;
		height: 100%;
		left: 0;
		bottom: 0;
	}

	.maybe-ydk {
		margin-top: 2.5rem;
	}

	.maybe-ydk-item {
		justify-content: space-between !important;
	}

	.child-page-banner {
		background-image: url('/wp-content/uploads/2024/01/bg_page_contact.jpg');
	}

	#blog-post .text-center {
		width: 88vw;
		grid-column-start: 1
	}

	#blog-post .text-center li>span,
	#blog-post .text-center li>a {
		border-radius: unset !important;
	}

	#blog-post .nav-pagination>li>.current,
	.nav-pagination>li>a:hover,
	.nav-pagination>li>span:hover {
		background-color: #222 !important;
		border-color: #222 !important;
	}

	#blog-post .nav-pagination>li>a,
	#blog-post .nav-pagination>li>span {
		border: unset !important;
	}

	#blog-post .next.page-numbers,
	#blog-post .prev.page-numbers {
		display: none;
	}

	.fz-pagination {
		display: flex;
	}

	.fz-pagination .prev,
	.fz-pagination .next {
		display: none !important;
	}

	.fz-pagination .page-numbers {
		background: #fff;
		min-width: 2.5rem;
		height: 2.5rem;
		color: #222;
		display: flex;
		align-items: center;
		justify-content: center;
		cursor: pointer;
		font-size: 0.875rem;
		font-style: normal;
		font-weight: 500;
		line-height: 120%;
		letter-spacing: 0.00875rem;
		transition: all 500ms;
	}

	.fz-pagination .page-numbers:hover,
	.fz-pagination .page-numbers.current {
		background: #222;
		color: #fff;
	}

	.maybe-ydk-category-item.active a,
	.maybe-ydk-category-item:hover a {
		color: inherit;
	}

	.maybe-ydk-category-item {
		padding: 0;
	}

	.maybe-ydk-category-item>a>h2 {
		padding: 0.5rem 0.75rem;
		display: block;
		width: 100%;
		height: 100%;
		font-size: 0.875rem;
		color: #222;
		font-weight: 800;
		letter-spacing: 0.00875rem;
		line-height: 120%;
	}
	.maybe-ydk-category-item>a>h2:hover{
		color: #F1F1F1;
	}
	.maybe-ydk-category-item.active>a>h2{
		color: #f1f1f1;
	}
	.tour-item-btn>button:first-child span {
		color: #fff;
	}
	.info-img-hover-main .info-img-hover-main-highlight p {
			font-size: 0.875rem;
			font-weight: 400;
			line-height: 150%;
			letter-spacing: 0.00219rem;
			color: #fff;
		    margin-bottom: 0.25rem;
	}
	.tour-item-btn .book-tour-btn-g{
		color: #fff;
	}
	.all-term{
		padding: 0 1rem;
		display: flex;
		justify-content: center;
		align-items: center;
		height: 100%;
	}
	@media only screen and (max-width: 767px) {
		.info-img-hover-main .info-img-hover-main-highlight p{
			color:  #454545;
			font-size: 3.73333rem;
			line-height: 150%;
			letter-spacing: 0.00933rem;
		}
		.tour-item-btn>button:first-child span,
		.tour-item-btn > button a svg{
			display: none;
		}
		.maybe-ydk-category-item>a>h2 {
			padding: 2.13rem;
			font-size: 3.2rem;
			letter-spacing: 0.03733rem;
		}

		.fz-pagination .page-numbers {
			width: 10.66667rem;
			min-height: 10.66667rem;
			font-size: 3.73333rem;
			letter-spacing: 0.03733rem;
		}

		.letRideSwiper .tour-info-detail-item>span {
			color: #1D1D1D;
		}

		.tourList-slide-info .tour-info-detail-item span:nth-child(4) {
			font-weight: 700;
		}

		.tourList-slide-info .tour-info-detail-item span:nth-child(3) {
/* 			margin-right: 2.13rem; */
			margin-left: 0;
		}

		.letRideSwiper .tourList-slide-info .tour-info-detail-item>span:nth-child(3) {
			white-space: nowrap;
		}

		.maybe-ydk {
			width: 100%;
			margin-top: 4.27rem;
		}

		.tour-item-btn .btn-global a {
			color: #fff;
		}
	}
</style>
<?php
$banner = get_field('banner');
?>
<div class="child-page-banner banner-trigger" style="background-image: url(<?php echo ($banner['bg_img']); ?>)">
	<div class="child-page-banner-overlay">
	</div>
	<div class="child-page-banner-container">
		<h1 class="child-page-banner-title">
			<?php echo ($banner['title_heading']); ?>
		</h1>
		<p class="child-page-banner-description">
			<?php echo ($banner['sub_heading']); ?>
		</p>
	</div>
</div>
<div class="breadcrumb">
	<?php
	$breadcrumb = get_field('breadcrumb');
	?>
	<div class="box-container">
		<span class="bread-crumb-text"><a href="/"><?php echo ($breadcrumb['breadcrumb_page']); ?></a></span>
		<span class="bread-crumb-link"><?php echo ($breadcrumb['breadcrumb_current_page']); ?></span>
	</div>
</div>
<?php echo do_shortcode('[ajax_filter_posts]');   ?>
<div class="top-destinations">
	<div class="top-destinations-heading">
		<h2 class="section-title"> Top destinations</h2>
		<button class="btn-global"> <a href="/destination">View all</a> </button>
	</div>
	<div class="swiper topDestinationSwiper">
		<div class="swiper-wrapper">
			<?php echo do_shortcode("[amazing_destination_all]"); ?>
		</div>
		<div class="swiper-pagination"></div>
	</div>
</div>
<div class="let-ride-with-us">
	<h2 class="section-title box-container"> LET’S RIDE WITH US </h2>
	<div class="let-ride-with-us-slide">
		<div class="swiper letRideSwiper">
			<div class="swiper-wrapper">
				<?php echo do_shortcode("[let_ride_with_us_tour]"); ?>
			</div>
			<div class="swiper-button-next btn-swiper-global">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
				</svg>
			</div>
			<div class="swiper-button-prev btn-swiper-global">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
				</svg>
			</div>
			<div class="swiper-pagination"></div>
		</div>
		<div class="slide-item-hover">
			<?php echo do_shortcode("[let_ride_with_us_tour_hover]"); ?>
		</div>
	</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script src="<?php echo get_theme_file_uri() . '/assets/js/allBlog.js?v=1.18'; ?>"> </script>
<?php
get_footer();
?>