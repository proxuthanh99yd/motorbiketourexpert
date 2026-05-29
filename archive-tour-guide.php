<?php

/**
 * Template Name: All tours
 * Template Post Type: archieve 
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css', array(), '1.0.16');
// wp_enqueue_style('allTours', get_theme_file_uri() . '/assets/css/allTours.css', array(), '1.0.10');
get_header();

$one_page_count = 12;

$data = tour_filtered_information($one_page_count);

$filtered_tours  = $data['tours'];
$cur_page = $_GET['page'] ?? 1;
$our_tour_search = $_GET['our_tour'] ?? null;
$start_search = $_GET['start'] ?? null;
// $day_search_encode = $_GET['day'] ?? null;
$day_search_encode = $_GET['day'] ?? null;
$day_search = $day_search_encode ? base64_decode($day_search_encode) : null;
$level_search = $_GET['level'] ?? null;
$our_tour_slug_input = $_GET['ourTourName'] ?? null;

?>
<style>
@keyframes mulShdSpin{0%,to{box-shadow:0-2.6em 0 0#fff,1.8em -1.8em 0 0 rgba(255,255,255,.2),2.5em 0 0 0 rgba(255,255,255,.2),1.75em 1.75em 0 0 rgba(255,255,255,.2),0 2.5em 0 0 rgba(255,255,255,.2),-1.8em 1.8em 0 0 rgba(255,255,255,.2),-2.6em 0 0 0 rgba(255,255,255,.5),-1.8em -1.8em 0 0 rgba(255,255,255,.7)}12.5%{box-shadow:0-2.6em 0 0 rgba(255,255,255,.7),1.8em -1.8em 0 0#fff,2.5em 0 0 0 rgba(255,255,255,.2),1.75em 1.75em 0 0 rgba(255,255,255,.2),0 2.5em 0 0 rgba(255,255,255,.2),-1.8em 1.8em 0 0 rgba(255,255,255,.2),-2.6em 0 0 0 rgba(255,255,255,.2),-1.8em -1.8em 0 0 rgba(255,255,255,.5)}25%{box-shadow:0-2.6em 0 0 rgba(255,255,255,.5),1.8em -1.8em 0 0 rgba(255,255,255,.7),2.5em 0 0 0#fff,1.75em 1.75em 0 0 rgba(255,255,255,.2),0 2.5em 0 0 rgba(255,255,255,.2),-1.8em 1.8em 0 0 rgba(255,255,255,.2),-2.6em 0 0 0 rgba(255,255,255,.2),-1.8em -1.8em 0 0 rgba(255,255,255,.2)}37.5%{box-shadow:0-2.6em 0 0 rgba(255,255,255,.2),1.8em -1.8em 0 0 rgba(255,255,255,.5),2.5em 0 0 0 rgba(255,255,255,.7),1.75em 1.75em 0 0#fff,0 2.5em 0 0 rgba(255,255,255,.2),-1.8em 1.8em 0 0 rgba(255,255,255,.2),-2.6em 0 0 0 rgba(255,255,255,.2),-1.8em -1.8em 0 0 rgba(255,255,255,.2)}50%{box-shadow:0-2.6em 0 0 rgba(255,255,255,.2),1.8em -1.8em 0 0 rgba(255,255,255,.2),2.5em 0 0 0 rgba(255,255,255,.5),1.75em 1.75em 0 0 rgba(255,255,255,.7),0 2.5em 0 0#fff,-1.8em 1.8em 0 0 rgba(255,255,255,.2),-2.6em 0 0 0 rgba(255,255,255,.2),-1.8em -1.8em 0 0 rgba(255,255,255,.2)}62.5%{box-shadow:0-2.6em 0 0 rgba(255,255,255,.2),1.8em -1.8em 0 0 rgba(255,255,255,.2),2.5em 0 0 0 rgba(255,255,255,.2),1.75em 1.75em 0 0 rgba(255,255,255,.5),0 2.5em 0 0 rgba(255,255,255,.7),-1.8em 1.8em 0 0#fff,-2.6em 0 0 0 rgba(255,255,255,.2),-1.8em -1.8em 0 0 rgba(255,255,255,.2)}75%{box-shadow:0-2.6em 0 0 rgba(255,255,255,.2),1.8em -1.8em 0 0 rgba(255,255,255,.2),2.5em 0 0 0 rgba(255,255,255,.2),1.75em 1.75em 0 0 rgba(255,255,255,.2),0 2.5em 0 0 rgba(255,255,255,.5),-1.8em 1.8em 0 0 rgba(255,255,255,.7),-2.6em 0 0 0#fff,-1.8em -1.8em 0 0 rgba(255,255,255,.2)}87.5%{box-shadow:0-2.6em 0 0 rgba(255,255,255,.2),1.8em -1.8em 0 0 rgba(255,255,255,.2),2.5em 0 0 0 rgba(255,255,255,.2),1.75em 1.75em 0 0 rgba(255,255,255,.2),0 2.5em 0 0 rgba(255,255,255,.2),-1.8em 1.8em 0 0 rgba(255,255,255,.5),-2.6em 0 0 0 rgba(255,255,255,.7),-1.8em -1.8em 0 0#fff}}.all-tours-list{position:relative}.loader,.top-destinations-item-picture>a img{position:absolute;top:0;left:0;width:100%;height:100%}.loader{z-index:12;display:none;background-color:rgba(0,0,0,.5)}.loading{font-size:10px;width:.5rem;height:.5rem;border-radius:50%;position:relative;text-indent:-9999em;animation:mulShdSpin 1.1s infinite ease;transform:translateZ(0);margin:2rem auto 0}.all-tours .banner-search-tour-input-title span{color:#828282}.all-tours .banner-search-tour-input-label{color:#262626}.all-tours .banner-search-tour-input{width:21.91rem;flex-shrink:0;border:1px solid #c5c5c5}.all-tours .banner-search-tour{margin-top:2.5rem;position:relative;z-index:3}.all-tours-list{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:24px;margin-top:1.5rem}.all-tours-list .tour-info-detail-item>span,.allToursPopularTOurSwiper .tour-info-detail-item>span{color:#1d1d1d}.allToursPopularTOurSwiper{width:95.5rem;margin:0 auto;padding:0 4rem!important;margin-top:2rem}.allToursPopularTOurSwiper .swiper-button-next::after,.allToursPopularTOurSwiper .swiper-button-prev::after{display:none}.allToursPopularTOurSwiper::after,.allToursPopularTOurSwiper::before{content:"";background:#fff;height:100%;position:absolute;top:0;z-index:2}.allToursPopularTOurSwiper::before{width:3.9rem;left:0}.allToursPopularTOurSwiper::after{width:3.8rem;right:0}.allToursPopularTour .section-title{color:#1a1a1a;width:87.5rem;margin:0 auto;text-transform:uppercase}.allToursPopularTour{margin-top:6.25rem;position:relative}.topDestinationSwiper{height:35.625rem;padding-bottom:2rem!important;margin-top:1.56rem}.topDestinationSwiper .swiper-slide:hover .top-destinations-item-picture>a img{transform:scale(1.1)}.topDestinationSwiper .tour-info-thumbs{position:absolute;opacity:0;top:1rem;left:1rem;transition:all 300ms}.top-destinations{margin-top:6.25rem}.top-destinations-item-picture>a img{object-fit:cover;opacity:1;transition:all 300ms}.topDestinationSwiper .swiper-slide>div:nth-child(3){position:relative;z-index:2;width:100%;flex-shrink:0}.top-destinations-item-info{width:91.36%;margin:0 auto;padding-bottom:.5rem;border-bottom:1px solid rgba(255,255,255,.4);position:relative}.top-destinations-item-info p a{color:#fff}.top-destinations-item-info p{color:#fff;font-family:"Trip Sans";font-size:1.25rem;font-style:normal;font-weight:800;line-height:120%;overflow:hidden;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2}.top-destinations-item-info-destination{display:flex;align-items:center;position:absolute;right:0;bottom:0;padding:.25rem .37rem;background:#fff}.top-destinations-item-info-2{display:flex;width:91.36%;margin:0 auto;margin-top:1.25rem}.top-destinations-item-info-2>div{display:flex;align-items:center}.top-destinations-item-info-2>div:not(:first-child){margin-left:2.25rem}.topDestinationSwiper .swiper-slide{display:flex;align-items:end;padding-bottom:1.72rem;overflow:hidden}.top-destinations-item-info-destination span{display:inline-block;color:#262626;font-family:"Trip Sans";font-size:.75rem;font-style:normal;font-weight:800;line-height:120%;letter-spacing:.00375rem;margin-left:.25rem}.top-destinations-item-info-2>div>span{color:#f1f1f1;font-family:"Trip Sans";font-size:.875rem;font-style:normal;font-weight:700;line-height:120%;letter-spacing:.00875rem;margin-left:.5rem}.top-destinations-item-overlay{position:absolute;bottom:0;left:0;width:100%;height:0%;background:linear-gradient(180deg,transparent 0,rgba(0,0,0,.15) 36.12%,#000 100%);transition:all 300ms}.topDestinationSwiper .swiper-slide:hover .tour-info-thumbs,.topDestinationSwiper .tour-info-thumbs>div.active:before,.topDestinationSwiper .tour-info-thumbs>div:hover:before{opacity:1}.topDestinationSwiper .swiper-slide:hover .top-destinations-item-overlay{height:50%}.topDestinationSwiper .tour-info-thumbs>div::before{opacity:.4}.topDestinationSwiper .tour-info-thumbs>div{width:7.1rem;height:5.75rem}.topDestinationSwiper .tour-info-thumbs>div:not(:first-child){margin-left:.88rem}.topDestinationSwiper .swiper-button-prev{left:4.75rem}.topDestinationSwiper .swiper-button-next{right:4.75rem}.top-destinations-heading{display:flex;justify-content:space-between;align-items:center;width:87.5rem;margin:0 auto}.top-destinations-heading>button{width:8.6875rem;height:2.75rem;border:0;margin-top:1.75rem;background:#f96515;color:#fff}.topDestinationSwiper .swiper-pagination{bottom:0}.topDestinationSwiper .swiper-pagination .swiper-pagination-bullet{width:4.90278rem;height:.25rem;background:#cbcbcb;border-radius:0;opacity:1}.topDestinationSwiper .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active{background:#f96515}.top-destinations .section-title{color:#171717;text-transform:uppercase}.top-destinations-btn{position:absolute;right:1.37rem;bottom:1.62rem;opacity:0;z-index:3;transition:all 300ms}.top-destinations-btn svg{width:1.5rem;height:auto}.topDestinationSwiper .swiper-slide:hover .top-destinations-btn{opacity:1}.northern-vietnam-overview,.overview-btn button{display:flex;flex-direction:column;align-items:center}.northern-vietnam-overview{width:72.5625rem;margin:0 auto;margin-top:6.25rem;background:#fff;box-shadow:rgba(17,34,57,.1)0-50px 30px;border-radius:.25rem;text-align:justify;padding:1.875rem}.northern-vietnam-overview>.northern-vietnam-content::before{display:block;width:100%;height:100%;visibility:visible;content:"";position:absolute;top:0;left:0;background:linear-gradient(180deg,rgba(255,255,255,0)0,rgba(255,255,255,.98) 97.92%)}.overview-btn{display:flex;justify-content:center;margin-bottom:6.25rem}.overview-btn button{margin-top:1.75rem;color:#262626;font-family:"Trip Sans";font-size:.875rem;font-style:normal;font-weight:700;line-height:120%;letter-spacing:.00875rem;background:0 0;border:0;cursor:pointer}.northern-vietnam-overview>.northern-vietnam-content{display:flex;flex-direction:column;width:100%;margin-top:1.25rem;height:7.875rem;overflow:hidden;position:relative}.overview-btn button:last-child{display:none}.alltour-filter-selected{display:flex;justify-content:space-between;width:87.5rem;margin:0 auto;margin-top:.94rem;position:relative;z-index:2}.alltour-filter-selected .filter-left .filter-item{color:#262626;font-family:"Trip Sans";font-size:.75rem;font-style:normal;font-weight:700;line-height:120%;letter-spacing:.00375rem;padding:.56rem .75rem;background:#f8f8f8;display:none}.alltour-filter-selected .filter-left{display:flex}.alltour-filter-selected .filter-left .filter-item span{color:#454545;font-weight:400}.alltour-filter-selected .filter-left .filter-item:not(:first-child){margin-left:.75rem}.alltour-filter-selected .filter-right ul{position:absolute;right:0;visibility:hidden;opacity:0;list-style-type:none;background:#222;color:#fff;width:max-content;padding:.75rem;margin:0;transition:all 300ms}.alltour-filter-selected .filter-right{position:relative}.alltour-filter-selected .filter-left .filter-item svg{width:.5rem;height:auto;margin-left:.75rem;cursor:pointer}.all-tours-pagination .page,.alltour-filter-selected .filter-right .filter-right-wrapper{display:flex;align-items:center;cursor:pointer;font-size:.875rem;font-style:normal;line-height:120%;letter-spacing:.00875rem}.alltour-filter-selected .filter-right .filter-right-wrapper{color:#262626;font-family:"Trip Sans";font-weight:700}.alltour-filter-selected .filter-right .filter-right-wrapper span{color:#828282;font-weight:400}.all-tours-pagination{display:flex;justify-content:center;margin-top:2rem}.all-tours-pagination .page{background:#fff;min-width:2.5rem;height:2.5rem;color:#222;justify-content:center;font-weight:500;transition:all 500ms}.all-tours-pagination .page.active,.all-tours-pagination .page:hover{background:#222;color:#fff}.northern-vietnam-overview>.northern-vietnam-content.active{height:fit-content}.northern-vietnam-overview>.northern-vietnam-content.active::before{visibility:hidden}.all-tours-list-container .sort-mb,.allToursPopularTour .aboutTextInfinite,.banner-button-search-tour{display:none}.northern-vietnam-overview .section-title{color:#171717;text-align:center;margin-top:3rem}.all-tours-item{position:relative}.all-tours-item .tourList-slide-info-img-hover{transform:translateX(0)}.all-tours-item:nth-child(4n+1) .tourList-slide-info-img-hover{left:calc((87.5rem - 72px)/4)}.all-tours-item:nth-child(4n+2) .tourList-slide-info-img-hover{left:-24px}.all-tours-item:nth-child(4n+3) .tourList-slide-info-img-hover{left:auto;right:-24px}.all-tours-item:nth-child(4n+4) .tourList-slide-info-img-hover{left:auto;right:calc((87.5rem - 72px)/4)}.all-tours-seemore{display:none}.banner-search-tour-input-title img:nth-child(1),.banner-search-tour-input-title img:nth-child(4),.banner-search-tour-input-title img:nth-child(5),.banner-search-tour-input-title>img:nth-child(1),.banner-search-tour-input:hover .banner-search-tour-input-title>img:nth-child(1){display:block}.banner-search-tour-input-choose{background:#222;color:#fff;padding:1rem}.all-tours .banner-search-tour-input,.alltour-filter-selected .filter-right ul li{cursor:pointer}.alltour-filter-selected .filter-right ul li:not(:last-child),.banner-search-tour-input-choose li:not(:last-child){margin-bottom:.5rem}.northern-vietnam-content{color:#454545;font-size:.875rem;font-style:normal;font-weight:400;line-height:150%;letter-spacing:.00219rem}@media only screen and (min-width:768px) and (max-width:1023px){.all-tours-list{grid-template-columns:repeat(3,minmax(0,1fr))}.all-tours-item:nth-child(3n+1) .tourList-slide-info-img-hover{left:calc(((87.5rem - 48px)/3)/2)}.all-tours-item:nth-child(3n+2) .tourList-slide-info-img-hover{left:calc(((-87.5rem + 48px)/3)/2)}.all-tours-item:nth-child(3n+3) .tourList-slide-info-img-hover{right:calc(((87.5rem - 48px)/3)/2);left:auto}.northern-vietnam-content{font-size:1.16667rem;letter-spacing:.00292rem}.top-destinations-item-info p{font-size:1.66667rem;max-width:65%}.top-destinations-item-info-destination span{font-size:1rem;letter-spacing:.005rem}.alltour-filter-selected .filter-right .filter-right-wrapper,.alltour-filter-selected .filter-right ul,.overview-btn button,.top-destinations-item-info-2>div>span{font-size:1.16667rem}.alltour-filter-selected .filter-left .filter-item{font-size:1rem}.banner-search-tour-input-title span{font-size:1.166667rem}}@media only screen and (max-width:767px){.all-tours-item:nth-child(3n+1) .tourList-slide-info-img-hover{left:0}.banner-search-tour{width:100%;flex-wrap:wrap}.banner-search-tour-input:nth-child(2),.banner-search-tour-input:nth-child(3){width:50%}.banner-search-tour-input:nth-child(1),.banner-search-tour-input:nth-child(4){width:100%}.banner-search-tour-input:nth-child(1){z-index:4}.banner-search-tour-input:nth-child(2){z-index:3}.banner-search-tour-input:nth-child(3){z-index:2}.banner-search-tour-input-title img{height:5.33333rem}.banner-search-tour-input-title span{color:#a9a9a9;font-size:3.2rem;letter-spacing:.016rem;margin-left:2.13rem}.banner-search-tour-input-label{color:#262626;letter-spacing:.03733rem;font-size:3.73333rem;margin-top:3.2rem}.banner-search-tour-input{height:21.6rem;background:#fff;padding:4.27rem;border:1px solid #000}.all-tours .banner-search-tour-input{border-color:#000}.all-tours .banner-search-tour{margin-top:0}.banner-search-tour-input-choose li{padding:4.27rem;font-size:3.73333rem;background:#222;color:#fff}.banner-button-search-tour{display:block;width:100%;height:14.93333rem;font-size:3.73333rem;background:#222;color:#fff}.all-tours-list-container .sort-mb{display:flex;justify-content:space-between;padding:3.53rem 4.27rem;position:relative;top:0;background:#fff;z-index:2;width:100vw;margin-left:-4.27rem}.all-tours-list-container .sort-mb>div{color:#828282;font-size:3.2rem;font-style:normal;font-weight:700;line-height:120%;letter-spacing:.016rem;display:flex;align-items:center}.all-tours-list-container .sort-mb svg{width:4.26667rem;height:auto}.allToursPopularTOurSwiper::after,.allToursPopularTOurSwiper::before,.alltour-filter-selected{display:none}.all-tours-list{display:grid;grid-template-columns:repeat(1,minmax(0,1fr));gap:24px;margin-top:0}.allToursPopularTOurSwiper{width:91.73333rem;padding:0 0 7.26667rem!important;margin-top:5.33rem}.all-tours .tour-info-list,.all-tours .tour-item-price,.all-tours .tourList-slide-info .tour-item-title{width:85.33333rem!important}.allToursPopularTour .section-title{width:91.73333rem;display:none}.allToursPopularTour .swiper-pagination-bullet{width:2.13333rem;height:2.13333rem;background:#d9d9d9;border-radius:0}.allToursPopularTour .swiper-pagination-bullet.swiper-pagination-bullet-active{background:#e35c13}.allToursPopularTour .aboutTextInfinite{display:block}.aboutTextInfinite .swiper-slide{color:#c5c5c5;font-size:9.86667rem;font-style:normal;font-weight:900;line-height:100%;letter-spacing:.18rem}.top-destinations{display:none}.northern-vietnam-overview{width:91.46666rem}.northern-vietnam-overview .section-title{max-width:78.4rem}.northern-vietnam-content{font-size:3.73333rem;font-style:normal;letter-spacing:.00219rem}.northern-vietnam-overview>.northern-vietnam-content{height:41.06667rem}.overview-btn button{font-size:3.73333rem}.all-tours-item:nth-child(4n+1) .tourList-slide-info-img-hover,.all-tours-item:nth-child(4n+2) .tourList-slide-info-img-hover{left:0}.all-tours-item:nth-child(4n+3) .tourList-slide-info-img-hover{right:0}.all-tours-item:nth-child(4n+4) .tourList-slide-info-img-hover{right:0;left:auto}.allToursPopularTour .tourList-slide-info-img-hover{left:4.27rem;right:auto;width:91.73333rem;height:calc(100% - 35.5rem);bottom:20rem}.all-tours-pagination{display:none}.all-tours-seemore{margin-top:8.53rem;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#262626;font-size:3.73333rem;font-style:normal;font-weight:700;line-height:120%;letter-spacing:.00875rem}.price-filter-mb{position:relative}.price-filter-mb-list{position:absolute;visibility:hidden;opacity:0;top:100%;right:0;padding:2.5rem;width:30rem;margin:0;background:#222;color:#fff;list-style-type:none;transition:all 300ms}.price-filter-mb-list li:not(:last-child){margin-bottom:1.5rem}}
    .all-tours-list {
        position: relative;
    }
	#numberpage{
		display: flex;
		justify-content: center;
		align-items: center;
		margin-top: 2.5rem;
	}
	#numberpage li{
		width: 2.5rem;
		height: 2.5rem;
		display: flex;
		align-items: center;
		justify-content: center;
		transition: all 0.3s;
		font-size: 1.1rem;
		cursor:pointer;
		color: #7C7C7C;
	}
	
	#numberpage li.current{
		background: #222;
		border-color: #222 !important;
		color: #fff
	}
	#numberpage li:hover {
		background: #222;
		border-color: #222 !important;
		color: #fff;
	}
	@media screen and (max-width: 767px){
		#numberpage li{
			width: 5rem;
			height: 5rem;
			font-size: 2.5rem;
		}
		#numberpage{
			margin-top: 6.5rem;
		}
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

    .loader.active {
        display: block;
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
    .banner-search-tour-input-choose.hidden {
        display: none;
    }

    .outTour.hidden {
        display: none;
    }
    @media screen and (min-width: 767px) and (max-width: 1023px){
        .info-img-hover-main .info-img-hover-main-highlight p{
            font-size: 1.16666rem
        }
    }
	@media screen and (min-width: 768px){
		.tour-item-price{
			padding-left: 1rem;
			margin: unset;
			margin-top: 1rem;
		}
        .allToursPopularTOurSwiper .swiper-slide{
            width: 23%;
            margin-right: 24px
        }
	}
	.all-tours-list div.text-center{
		grid-column-start: 1;
	}
	.swiper.allToursPopularTOurSwiper .swiper-slide{
		border: 1px solid #C5C5C5;
	}
	.tour-item-btn>button a svg {
		width: 1rem;
		height: 1rem;
		display: none;
	}
	.tour-item-btn > button a span {
		width: 1rem;
		height: 1rem;
		display: none;
	}
	.tour-item-btn>button:nth-child(2):hover a svg {
		display: block;
	}
	.tour-item-btn>button:first-child:hover a span {
		display: block;
	}
	.all-tours-list div.text-center {
		position: relative;
		width: 88vw;
	}
	.all-tours-list div.text-center li:first-child > a,
	.all-tours-list div.text-center li:last-child > a {
		display: none;
	}
	.all-tours-list .nav-pagination>li>.current, .nav-pagination>li>a:hover, .nav-pagination>li>span:hover{
		background-color: #222 !important;
    	border-color: #222 !important;
	}
	.all-tours-list .nav-pagination>li>a, .all-tours-list .nav-pagination>li>span {
		border: unset !important;
		border-radius: unset !important;
	}
    .banner-search-tour-input-title img:nth-child(1),
    .banner-search-tour-input-title img:nth-child(5),
    .banner-search-tour-input-title img:nth-child(4) {
        display: block;
    }

    .banner-search-tour-input-choose {
        z-index: 2;
    }

    .tourList-slide-info-img-hover>img {
        position: absolute;
        width: 100%;
        height: 100%;
        z-index: -1;
        top: 0;
        bottom: 0;
        left: 0;
    }

    .info-img-hover-main-highlight p {
        color: #f1f1f1;
        font-size: 0.875rem;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: 0.00219rem;
        margin-bottom: 0.25rem;
    }
	.northern-vietnam-content p {
		color: #454545;
		font-family: "Trip Sans";
		font-size: 0.875rem;
		line-height: 150%;
		letter-spacing: 0.00219rem;
		margin-top: 0.25rem;
		margin-bottom: 0.5rem;
	}
	.northern-vietnam-content h2{
		margin-top: 1rem;
		margin-bottom: 1rem;
		width: 100%;
	}
	.northern-vietnam-content h3{
		margin-top: 1.5rem;
    	margin-bottom: 0.75rem
	}
	.northern-vietnam-content ul{
		padding-inline-start: 40px;
    	margin: unset;
	}
	.northern-vietnam-content ul ul{
		list-style-type: circle;
	}
    @media only screen and (max-width: 767px) {
		.sort-mb > div.active{
			color: #000;
		}
        .info-img-hover-main-highlight p {
            font-size: 3.7333rem;
            color: #262626;
        }
		.northern-vietnam-content p{
			font-size: 3.73333rem;
			font-style: normal;
			letter-spacing: 0.00219rem;
			margin-top: 1.25rem !important;
		}
		.northern-vietnam-content h3{
			font-size: 4.2rem;
			margin-top: 2rem !important;
		}
		.northern-vietnam-content h2{
			font-size: 4.73333rem;
			margin-top: 2.5rem !important;
		}
		.northern-vietnam-content ul{
			padding-inline-start: 20px;
		}
    }
</style>

<div class="all-tours">
<div class="child-page-banner banner-trigger" style="background-image: url('<?php echo get_field('image', 'option'); ?>')">

        <div class="child-page-banner-overlay">
        </div>
        <div class="child-page-banner-container">
            <h1 class="child-page-banner-title">
               <?php the_field('heading','option');  ?>
            </h1>
            <p class="child-page-banner-description">
                <?php the_field('description', 'option'); ?>
            </p>
        </div>
    </div>
    <div class="breadcrumb">
        <div class="box-container">
            <span class="bread-crumb-text"><a href="/">Vietnam Motorbike Tours</a></span>
            <span class="bread-crumb-link">/ All tours</span>
        </div>
    </div>
    <div class="banner-search-tour box-container">
        <div class="banner-search-tour-input our-tour our-tour-all">
            <div class="banner-search-tour-input-title">
                <img src="/wp-content/uploads/2024/05/bikeicon.svg">
                <span> Our Tour </span>
            </div>
            <div class="banner-search-tour-input-label">
                <span class="<?= $our_tour_search ? 'data' : '' ?>"><?= !empty($our_tour_search) ? $our_tour_search : 'Choose Our Tour' ?>
</span>
				<input type="hidden" name="our_tour" data-value="<?php echo $our_tour_slug_input ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                    <path d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z" fill="#C5C5C5" />
                </svg>
            </div>
            <ul class="banner-search-tour-input-choose outTour">
				<?php foreach (get_list_our_tour() as $our_tour) :
									$our_tour_title = $our_tour->name;
// 								 	$our_tour_title = get_term_meta($our_tour_id, 'title', true);
// 					   				$name = $our_tour->name;
								 ?>
                                    <li value-data="<?php echo $name; ?>">
                                        <?php echo $our_tour_title; ?>
                                    </li>
                                <?php endforeach; ?>
            </ul>
        </div>
        <div class="banner-search-tour-input start start-all">
            <div class="banner-search-tour-input-title">
                <img src="/wp-content/uploads/2024/05/Component-147.svg">
                <span> Start City </span>
            </div>
            <div class="banner-search-tour-input-label">
                <?php
                $terms = get_terms(array('taxonomy' => 'real_location', 'hide_empty' => false));
                ?>
                <span class="<?= $start_search ? 'data' : '' ?>"><?= !empty($start_search) ? $start_search : 'Choose start city' ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                    <path d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z" fill="#C5C5C5" />
                </svg>
            </div>
            <ul class="banner-search-tour-input-choose start">
                <?php
                foreach ($terms as $cat) {
                ?>
                    <li><?= $cat->name ?></li>
                <?php } ?>
            </ul>
        </div>
        <div class="banner-search-tour-input number-day number-day-all">
            <div class="banner-search-tour-input-title">
                <img src="/wp-content/uploads/2024/05/Group-1.svg">
                <span> Number of Days </span>
            </div>
            <div class="banner-search-tour-input-label">
                <?php
                $terms = get_terms(array('taxonomy' => 'number-day', 'hide_empty' => false));
                ?>
                <span class="<?= $day_search ? 'data' : '' ?>"><?= $day_search ??  'Number of days' ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                    <path d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z" fill="#C5C5C5" />
                </svg>
            </div>
            <ul class="banner-search-tour-input-choose day">
                <?php
                foreach ($terms as $cat) {
                ?>
                    <li><?= $cat->name ?></li>
                <?php } ?>
            </ul>
        </div>
        <div class="banner-search-tour-input level level-all">
            <div class="banner-search-tour-input-title">
                <img src="/wp-content/uploads/2024/04/Group-1000004073.png">
                <span> Tour Level </span>
            </div>
            <div class="banner-search-tour-input-label">
                <span class="<?= $level_search ? 'data' : '' ?>"><?= !empty($level_search) ? $level_search : 'Tour level' ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                    <path d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z" fill="#C5C5C5" />
                </svg>
            </div>
            <ul class="banner-search-tour-input-choose level">
                <?php
                $terms = get_terms(array('taxonomy' => 'tour_level', 'hide_empty' => false));
                foreach ($terms as $cat) {
                ?>
                    <li><?= $cat->name ?></li>
                <?php } ?>
            </ul>
        </div>
        <button class="banner-button-search-tour" id="button-search-banner-tour"> SEARCH TOUR </button>
    </div>
    <div class="alltour-filter-selected">
        <div class="filter-left">
            <div class="filter-item" type="our_tour" <?= $our_tour_search ? 'style="display:block"' : '' ?>> Our Tour:
                <span><?= $our_tour_search ?></span>
                <svg class="close" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                    <path d="M9 1L1 9" stroke="#454545" stroke-linecap="round" />
                    <path d="M1 1L9 9" stroke="#454545" stroke-linecap="round" />
                </svg>
            </div>
            <div class="filter-item" type="start" <?= $start_search ? 'style="display:block"' : '' ?>> Start City:
                <span><?= $start_search ?></span>
                <svg class="close" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                    <path d="M9 1L1 9" stroke="#454545" stroke-linecap="round" />
                    <path d="M1 1L9 9" stroke="#454545" stroke-linecap="round" />
                </svg>
            </div>
            <div class="filter-item" type="day" <?= $day_search ? 'style="display:block"' : '' ?>> Number of Days:
                <span><?= $day_search ?></span>
                <svg class="close" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                    <path d="M9 1L1 9" stroke="#454545" stroke-linecap="round" />
                    <path d="M1 1L9 9" stroke="#454545" stroke-linecap="round" />
                </svg>
            </div>
            <div class="filter-item" type="level" <?= $level_search ? 'style="display:block"' : '' ?>> Tour Level:
                <span><?= $level_search ?></span>
                <svg class="close" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                    <path d="M9 1L1 9" stroke="#454545" stroke-linecap="round" />
                    <path d="M1 1L9 9" stroke="#454545" stroke-linecap="round" />
                </svg>
            </div>
        </div>
        <div class="filter-right">
            <div class="filter-right-wrapper"> Sort by:&nbsp;
                <span>Most viewed</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M8.00323 8.1955L4.88183 5.22614C4.72339 5.07527 4.52961 5 4.30052 5C4.07144 5 3.87776 5.07529 3.71934 5.22614L3.23758 5.68431C3.07921 5.83495 3 6.01932 3 6.23718C3 6.45504 3.07921 6.63932 3.23758 6.79019L7.4187 10.7739C7.57714 10.9246 7.77089 11 8.00001 11C8.22913 11 8.42273 10.9246 8.58123 10.7739L12.7624 6.79021C12.9208 6.63934 13 6.45508 13 6.2372C13 6.01932 12.9208 5.83497 12.7624 5.68433L12.2807 5.22616C12.1223 5.07529 11.9297 5.00002 11.7026 5.00002C11.4757 5.00002 11.2809 5.07531 11.1182 5.22616L8.00323 8.1955Z" fill="#C5C5C5" />
                </svg>
            </div>
            <ul id="sortby">
<!--                 <li data-filter data-sort="desc">Newest</li> -->
                <li data-filter="most_view">Most viewed</li>
<!--                 <li data-sort="asc">Oldest</li> -->
                <li data-filter="price" data-sort="price_asc">Price from lowest</li>
                <li data-filter="price" data-sort="price_desc">Price from highest</li>
            </ul>
        </div>
    </div>
    <div class="all-tours-list-container box-container">
        <div class="sort-mb">
<!--             <div data-filter data-sort="DESC">Newest</div>
            <div data-filter="popular">Oldest</div> -->
            <div data-filter="most_view">Most viewed</div>
            <div data-filter="price" data-sort="DESC">Price highest</div>
            <div data-filter="price" data-sort="ASC">Price lowest</div>
        </div>
        <div class="all-tours-list">
            <?php echo do_shortcode("[allTour]"); ?>
             <div class="loader">
                <div class="loading"></div>
            </div>
        </div>
		<div class="text-center">
				<ul id="numberpage" class="page-numbers pagination nav-pagination links text-center">
					
				</ul>
			</div>
    </div>
    <div class="allToursPopularTour">
        <h2 class="section-title"> POPULAR TOUR </h2>
        <div class="swiper aboutTextInfinite">
            <div class="swiper-wrapper">
                <div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
                <div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
                <div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
                <div class="swiper-slide"> THE MOST POPULAR TOURS * </div>
            </div>
        </div>
        <div class="swiper allToursPopularTOurSwiper">
            <div class="swiper-wrapper">
                <?php echo do_shortcode("[popular_tour_new]"); ?>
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
            <?php echo do_shortcode("[popular_tour_new_hover]"); ?>
        </div>
    </div>
    <div class="top-destinations">
        <div class="top-destinations-heading">
            <h2 class="section-title"> Top destinations</h2>
            <button class="btn-global"> View all </button>
        </div>
        <div class="swiper topDestinationSwiper">
            <div class="swiper-wrapper">
                <?php echo do_shortcode("[amazing_destination_all]"); ?>
            </div>
            <div class="swiper-button-next btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
            <div class="swiper-button-prev btn-swiper-global">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
    <??>
    <div class="northern-vietnam-overview">
        <h2 class="section-title"> </h2>
        <div class="northern-vietnam-content">
        </div>
        
    </div>
	<div class="overview-btn">
		<button>
			SEE MORE
			<svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
				<path d="M3.83333 6L8.5 10.6667L13.1667 6" stroke="#262626" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
			</svg>
		</button>
		<button>
			COLLAPSE
			<svg style="transform: rotate(180deg)" xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
				<path d="M3.83333 6L8.5 10.6667L13.1667 6" stroke="#262626" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
			</svg>
        </button>
	</div>
</div>



<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?php echo get_theme_file_uri() . '/assets/js/searchAllTourv09.js?v=16.60'; ?>"> </script>
<script>
	let listPagePhp = document.querySelectorAll('#number-pages > li')
	listPagePhp.forEach(li => {
    // Lấy ra thẻ a trong mỗi li
    let link = li.querySelector('a');
    
    if (link) {
        // Xóa thuộc tính href
        link.removeAttribute('href');
        
        // Tạo một thẻ span mới
        let span = document.createElement('span');
        
        // Sao chép nội dung của thẻ a vào thẻ span
        span.textContent = link.textContent;
        
        // Thay thế thẻ a bằng thẻ span
        li.replaceChild(span, link);
    }
});
</script>


<?php
get_footer();
?>