<?php
/**
* Template Name: About us
* Template Post Type: page
* 
* Displays the Home Template of the tourList-category-title section-title.
*/
wp_enqueue_style('global', get_stylesheet_directory_uri() . '/assets/css/global.css', array(), '1.0.13', 'all');
get_header();
?>
<style>
	.youtube-video{
		width: 100%;
		height: 100%;
		position: relative;
	}
	.youtube-video img {
		width: 100%;
		height: 100%;
	}
	.youtube-video svg {
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%,-50%);
		cursor: pointer;
	}
	
	#about-us .content-right > span:hover::after, #about-us .content-right > span:hover::before{
		display: flex;
		flex-shrink: 0;
	}
	#about-us .content-right > a:nth-child(2){
		top: 7%;
		left: 3%;
	}
	#about-us .content-right > a{
		border: 1px solid #CBCBCB;
		background: #FFF;
		padding: 0.26rem 0.79rem;
		color: #6A6A6A;
		font-size: 0.787rem;
		font-weight: 800;
		line-height: 120%;
		letter-spacing: 0.00394rem;
		display: flex;
		justify-content: center;
		align-items: center;
		width: fit-content;
		text-align: center;
		position: absolute;
		z-index: 11;
		cursor: pointer;
	}
	#about-us .content-right > a:nth-child(3){
		top: 1%;
		left: 7%;
	}
	#about-us .content-right > a:nth-child(4) {
		top: 2%;
		left: 34%;
	}
	#about-us .content-right > a:nth-child(5) {
		top: 17%;
		left: 5%;
	}
	#about-us .content-right > a:nth-child(6) {
		top: 44%;
		left: 48%;
	}
	#about-us .content-right > a:nth-child(7) {
		top: 53%;
		left: 36%;
	}
	#about-us .content-right > a:nth-child(8) {
		top: 66%;
		left: 21%;
	}
	#about-us .content-right > a:nth-child(9) {
		bottom: 11%;
		left: 43%;
	}
	#about-us .content-right > a:nth-child(10) {
		bottom: 8%;
		left: 6%;
	}
	#about-us .content-right > a:nth-child(11) {
		top: 32%;
		left: 35%;
	}
	.content-right > a:hover{
		color: #b1480f !important;
		border: 3px solid #000 !important;
	}
		.content-right > a:nth-child(2)::after, .content-right > a:nth-child(3)::after, .content-right > a:nth-child(5)::after, .content-right > a:nth-child(7)::after, .content-right > a:nth-child(8)::after, .content-right > a:nth-child(10)::after {
		content: "";
		background: url(/wp-content/uploads/2024/01/Arrow_Left_MD.svg);
		width: 0.75rem;
		height: 0.75rem;
		background-size: cover;
		margin-left: 0.26rem;
		display: none;
	}
	.content-right > a:nth-child(4)::before, .content-right > a:nth-child(6)::before, .content-right > a:nth-child(9)::before, .content-right > a:nth-child(11)::before{
		content: "";
		rotate: 180deg;
		background: url(/wp-content/uploads/2024/05/Arrow_Left_MD.svg);
		width: 0.75rem;
		height: 0.75rem;
		background-size: cover;
		margin-right: 0.26rem;
		display: none;
	}
	.content-right > a:hover::after, .content-right > a:hover::before {
		display: flex;
		flex-shrink: 0;
	}
	@media screen and (min-width: 768px){
		.tripadvisor_legal-item > div:last-child{
			position: relative;
			top: 2rem;
			z-index: 9;
		}
		section.vision-mission{
			height: 29rem;
		}
	}
	#about-us .banner{
    height: 100%;
    position: relative;
    height: 23rem;
}
	section.vision-mission > .image > img:nth-child(1){
		display:none;
	}
	.content-about-us > .content-item{
		position: sticky;
		top: 3rem;
	}
	@media only screen and (max-width: 767px) {
		.content-about-us > .content-item{
			position: sticky;
		}
		#about-us .content-right > a{
			font-size: 2.21813rem;
			padding: 0.78rem 2.33rem;
		}
		.content-right > a:nth-child(4)::before, .content-right > a:nth-child(6)::before, .content-right > a:nth-child(9)::before, .content-right > a:nth-child(11)::before,
		.content-right > a:nth-child(2)::after, .content-right > a:nth-child(3)::after, .content-right > a:nth-child(5)::after, .content-right > a:nth-child(7)::after, .content-right > a:nth-child(8)::after, .content-right > a:nth-child(10)::after{
			width: 2.75rem;
			height: 2.75rem;
		}
	}
	#about-us .banner-content{
		display: flex;
		flex-direction: column;
		justify-content: center;
		align-items: center;
		height: 100%;
	}
#about-us .banner > img.banner {
    position: absolute;
    object-fit: cover;
    z-index: 0;
    bottom: 0;
    top: 0;
    left: 0;
    right: 0;
    width: 100%;
    height: 100%;
}
#about-us .banner > .overlay-banner{
    background: linear-gradient(180deg, rgba(2, 2, 2, 0.18) 28.31%, rgba(2, 2, 2, 0.80) 100%);
    position: absolute;
    inset: 0;
    width: 100%;
    z-index: 1;
}
#about-us .banner .banner-content > h1{
    font-size: 9.375rem;
    font-weight: 900;
    background: linear-gradient(0deg, rgba(249, 101, 21, 0.70) 0%, rgba(249, 101, 21, 0.70) 100%);
    color: transparent;
    -webkit-background-clip: text;
    background-clip: text;
    line-height: 130%;
    letter-spacing: 0.09375rem;
    text-transform: uppercase;
    position: relative;
    z-index: 3;
	background-image: url(/wp-content/uploads/2024/01/bg_title_heading.png);
	background-repeat: repeat;
    background-position: center center;
    -webkit-text-fill-color: transparent;
}
#about-us .banner .banner-content > p{
    width: 28.4375rem;
    position: relative;
    z-index: 3;
    color:  #FFF;
    text-align: center;
    font-size: 1rem;
    line-height: 120%;
    letter-spacing: 0.0125rem;
}
#about-us .about-us_map{
    display: flex;
    padding-bottom: 6.25rem;
}
#about-us .about-us_map .title{
    display: flex;
    padding: 0.81rem 0;
    margin-bottom: 2.5rem;
    border-bottom: 1px solid  #F1F1F1;
    backdrop-filter: blur(6.5px);
}
#about-us .about-us_map .title > span{
    color:  #828282;
    font-size: 0.75rem;
    font-weight: 700;
    line-height: 120%; 
    letter-spacing: 0.00375rem;
}
#about-us .about-us_map .title > span:last-child{
    color: #262626;
}
#about-us .about-us_map .content-left{
    width: 54rem;
    margin-left: 6.25rem;
    margin-right: 2.56rem;
}
#about-us .about-us_map .content-left > span{
    color:  #6A6A6A;
    font-size: 1rem;
    font-weight: 500;
    line-height: 120%; 
    letter-spacing: 0.0125rem;
}
#about-us .about-us_map .content-left > p {
    color:  #262626;
    width: 46.125rem;
    font-size: 2rem;
    font-weight: 800;
    line-height: 120%; 
    letter-spacing: 0.005rem;
}
#about-us .about-us_map .content-left > svg{
    width: 100%;
    margin: 0.62rem 0;
    height: auto;
}
#about-us .video-about-us{
    width: 100%;
    margin-top: 2.31rem;
    position: relative;
    height: 30.3245rem;
}
#about-us .about-us_map > .video-about-us:last-child{
    display: none;
}
#about-us .video-about-us iframe{
    width: 100%;
    height: 100%;
}
#about-us .video-about-us .overlay-image{
    position: absolute;
    width: 100%;
    height: 100%;
    bottom: 0;
    left: 0;
    right: 0;
}
#about-us .video-about-us > svg{
    position: absolute;
    z-index: 4;
    top: 50%;
    left: 50%;
    transform: translate(-50% ,-50%);
    cursor: pointer;
    width: 3.77119rem;
    height: 2.608rem;
}
#about-us .content-right{
    margin-top: 5rem;
    width: 30.92744rem;
    position: relative;
	height: 41.49556rem;
}
	@media screen and (max-width: 767px){
		#about-us .content-right{
			height: 122.7216rem;
		}
	}
#about-us .content-right > img {
   width: 100%;
   height: 100%;
}
#about-us .content-right > span {
    position: absolute;
    border: 1px solid #CBCBCB;
    background:  #FFF;
    padding: 0.26rem 0.79rem;
    color: #6A6A6A;
    font-size: 0.787rem;
    font-weight: 800;
    line-height: 120%;
    letter-spacing: 0.00394rem;
    display: flex;
    justify-content: center;
    align-items: center;
    width: fit-content;
    text-align: center;
    position: absolute;
    z-index: 11;
    cursor: pointer;
}
#about-us .img_trip_mb{
    display: none;
}
#about-us .content-right > span:nth-child(2) {
    top: 7%;
    left: 3%;
}
#about-us .content-right > span:nth-child(3) {
    top: 1%;
    left: 7%;
}
#about-us .content-right > span:nth-child(4) {
    top: 2%;
    left: 34%;
}
#about-us .content-right > span:nth-child(5) {
    top: 17%;
    left: 5%;
}
#about-us .content-right > span:nth-child(6) {
    top: 44%;
    left: 48%;
}
#about-us .content-right > span:nth-child(7) {
    top: 53%;
    left: 36%;
}
#about-us .content-right > span:nth-child(8) {
    top: 66%;
    left: 21%;
}
#about-us .content-right > span:nth-child(9) {
    bottom: 11%;
    left: 43%;
}
#about-us .content-right > span:nth-child(10) {
    bottom: 8%;
    left: 6%;
}
#about-us .content-right > span:nth-child(11) {
    top: 32%;
    left: 35%;
}
#about-us .content-right > span:nth-child(12) {
    bottom: 18%;
    right: 5%;
    background: transparent !important;
    border: none;
    color: #828282;
    font-size: 0.787rem;
    line-height: 120%;
    letter-spacing: 0.00275rem;
    cursor: unset !important;
    pointer-events: none;
}
#about-us .content-right > span:nth-child(13) {
    font-size: 0.787rem;
    line-height: 120%;
    letter-spacing: 0.00275rem;
    color: #828282;
    top: 40%;
    right: 5%;
    background: transparent !important;
    border: none;
    cursor: unset !important;
    pointer-events: none;
}

#about-us .content-right > span:nth-child(2)::after,
#about-us .content-right > span:nth-child(3)::after,
#about-us .content-right > span:nth-child(5)::after, 
#about-us .content-right > span:nth-child(7)::after, 
#about-us .content-right > span:nth-child(8)::after, 
#about-us .content-right > span:nth-child(10)::after {
    content: "";
    background: url(/wp-content/uploads/2024/05/Arrow_Left_MD.svg);
    width: 1rem;
    height: 1rem;
    background-size: cover;
    margin-left: 0.26rem;
    display: none;
}
#about-us .content-right > span:nth-child(4)::before, 
#about-us .content-right > span:nth-child(6)::before, 
#about-us .content-right > span:nth-child(9)::before, 
#about-us .content-right > span:nth-child(11)::before {
    content: "";
    rotate: 180deg;
    background: url(/wp-content/uploads/2024/05/Arrow_Left_MD.svg);
    width: 1rem;
    height: 1rem;
    background-size: cover;
    margin-right: 0.26rem;
    display: none;
}
#about-us .content-right > span:hover::after, 
#about-us .content-right > span:hover::before {
    display: block;
}
#about-us .content-right  > span:hover {
    color: #B1480F;
    border: 3px solid #000;
}
/* .content-about-us{
    padding-left: 6.25rem;
} */
.content-about-us > .content-item{
    display: flex;
    align-items: center;
    border-top: 1px dashed  #A9A9A9;
    border-bottom: 1px dashed  #A9A9A9;
}
.content-about-us > .content-item:last-child > .title > div svg{
	opacity:0;
	visibility:hidden;
}
	
.content-about-us > .content-item > .title{
	padding-left: 6.25rem;	
}
.content-about-us > .content-item > img {
    flex: 1;
    height: 27.5rem;
}
.content-about-us > .content-item > .title{
    height: 27.5rem;
    display: flex;
    padding-top: 2.5rem;
    flex-direction: column;
    
    background:  #FFF;
    padding-right: 3.81rem;
}
.content-about-us > .content-item > .title > div {
    display: flex;
    margin-top: 0.5rem;
}
.content-about-us > .content-item > .title > div svg {
    width: 0.8rem;
    height: 17.75rem;
    margin-right: 3.91rem;
    margin-top: 2.37rem;
    margin-left: 1.1rem;
}
.content-about-us > .content-item > .title > div  p {
    width: 25.8125rem;
    color:  #454545;
    font-size: 0.875rem;
    line-height: 150%; 
    letter-spacing: 0.00219rem;
}
.content-about-us > .content-item > .title > span {
    color:  #262626;
    font-size: 2rem;
    font-weight: 700;
    line-height: 120%; 
    letter-spacing: 0.005rem;
}

section.different{
    padding:6.25rem;
}
section.different > div:first-child{
    display: flex;
    align-items: center;
    position: relative;
    bottom: -1.9rem;
}
section.different > div:first-child > h2 {
    color: #262626;
    font-size: 3rem;
    font-weight: 800;
    line-height: 120%;
    width: 79.125rem;
    position: relative;
}
section.different > div:first-child > .line {
    position: absolute;
    width: 27.1875rem;
    border-bottom: 1px dashed #A9A9A9;
    right: 0.3rem;
}
section.different > div:first-child > svg {
    width: 0.5rem;
    height: 0.5rem;
    position: absolute;
    right: 32%
}
section.different > .different-content{
    position: relative;
}
section.different > .different-content:not(:nth-child(2)){
    display: flex;
    justify-content: flex-end;
    padding: 2rem 0;
}
section.different > .different-content:nth-child(2){
    border-right: 1px dashed #A9A9A9;
    display: flex;
    justify-content: flex-end;
    padding-top: 5.37rem;
    padding-bottom: 2rem;
}
section.different > .different-content > div:first-child{
    display: flex;
    justify-content: center;
    height: fit-content;
    align-items: center;
    margin-right: 4.81rem;
}
section.different > .different-content > div:first-child >img {
    width: 3.49988rem;
    height: 2.21131rem;
    margin-right: 1.5rem;
}
section.different > .different-content > div:first-child > span {
    color: #262626;
    width: 17rem;
    font-size: 1.5rem;
    font-weight: 800;
    line-height: 120%;
}
section.different > .different-content > p:nth-child(3){
    margin-left: 3.38rem;
    margin-right: 1.88rem;
}
section.different > .different-content > p{
    width: 26.25rem;    
    color:  #454545;
    font-size: 0.875rem;
    line-height: 150%;
    letter-spacing: 0.00219rem;
}
section.different > .different-content > svg {
    width: 1.5rem;
    height: 1.5rem;
    position: absolute;
    bottom: -0.55rem;
    right: -0.78rem;
}
section.different > .different-content:nth-child(3) > svg,
section.different > .different-content:nth-child(5) > svg,
section.different > .different-content:last-child > svg{
    bottom: -4.5%;
    left: -0.9%;
}

section.different > .different-content:nth-child(3){
    border-top: 1px dashed #A9A9A9;
    border-bottom: 1px dashed #A9A9A9;
    border-left: 1px dashed #A9A9A9;
}
section.different > .different-content:nth-child(4){
    border-right: 1px dashed #A9A9A9;
    border-bottom: 1px dashed #A9A9A9;
}
section.different > .different-content:nth-child(5){
    border-bottom: 1px dashed #A9A9A9;
    border-left: 1px dashed #A9A9A9;
}
section.different > .different-content:nth-child(6){
    border-right: 1px dashed #A9A9A9;
    border-bottom: 1px dashed #A9A9A9;
}
section.different > .different-content:nth-child(7){
    border-left: 1px dashed #A9A9A9;
}

section.vision-mission{
    margin: 0 6.25rem;
    border: 1px solid  #262626;
    display: flex;
}
section.vision-mission > div:first-child > div {
    color:  #454545;
    align-self: stretch;
    font-size: 0.875rem;
    letter-spacing: 0.00219rem;
    line-height: 1.5;
    padding: 1rem;
    transition: all 0.4s;
}
section.vision-mission .content-mission{
    opacity: 0;
    visibility: hidden;
}
section.vision-mission > div:first-child{
    position: relative;
    width: 25.6875rem;
}
section.vision-mission .content-mission,
section.vision-mission .content-vision{
    position: absolute;
}
section.vision-mission > .image{
    flex: 1;
    position: relative;
}
section.vision-mission > .image > img {
    width: 100%;
    height: 100%;
}
section.vision-mission > .image > div {
    position: absolute;
    display: flex;
    flex-direction: column;
    height: 100%;
    justify-content: space-between;
    top: 0;
    bottom: 0;
    left: 0;
}
section.vision-mission > .image > div span {
    writing-mode: vertical-rl;
    text-orientation: mixed;
    color: #FFF;
    font-size: 2rem;
    font-weight: 700;
    line-height: 120%;
    letter-spacing: 0.005rem;
    display: flex;
    padding: 1rem 1.25rem;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 0.625rem;
    align-self: stretch;
    background: rgba(0, 0, 0, 0.56);
    backdrop-filter: blur(3px);
    height: 15.125rem;
    cursor: pointer;
    border: 1px solid  #262626;
}
section.vision-mission > .image > div span:first-child{
    background: #FFF;
    color: #262626;
/*     border-bottom: none; */
}

section.tripadvisor_legal .tripadvisor_legal-item:first-child{
    margin-top: 6.25rem;
    margin-bottom: 6.25rem;
}
section.tripadvisor_legal .tripadvisor_legal-item{
    display: flex;
    padding: 0 6.25rem;
}
.tripadvisor_legal-item > div {
    margin-right: 1.5rem;
    width: 43rem;
}
.tripadvisor_legal-item > div > p {
    flex: 1;
    color:  #454545;
    font-size: 0.875rem;
    line-height: 150%; 
    letter-spacing: 0.00219rem;
}
.tripadvisor_legal-item > div > span {
    color:  #6A6A6A;
    font-size: 1rem;
    font-weight: 500;
    line-height: 1.2;
    letter-spacing: 0.0125rem;
}
.tripadvisor_legal-item > div > svg{
    width: 100%;
    margin: 0.62rem 0;
    height: auto;
}
.tripadvisor_legal-item > div > h3 {
    color:  #262626;
    font-size: 2rem;
    font-weight: 700;
    line-height: 120%; 
    letter-spacing: 0.005rem;
    margin-bottom: 1.25rem;
}
.tripadvisor_legal-item > div > .img {
    display: inline-flex;
    height: 3rem;
    padding: 0rem 0.75rem;
    align-items: center;
    gap: 0.75rem;
    border: 1px solid #000;
    background: #FFF;
}
.tripadvisor_legal-item > div > .img > img{
    width: 7rem;
    height: 1.5rem;
}
.tripadvisor_legal-item:nth-child(2){
    margin-top: 6.25rem;
}
section.tripadvisor_legal .image-back{
    height: 42.75rem;
    display: flex;
    position: relative;
}
section.tripadvisor_legal .image-back > img:first-child,
section.tripadvisor_legal .image-back > img:nth-child(2) {
    height: 100%;
    width: 52%;
	flex-shrink: 0;
    object-fit: cover;
	position: relative;
}
	section.tripadvisor_legal .image-back > img:first-child{
		z-index: 3;
	}
	section.tripadvisor_legal .image-back > img:nth-child(2){
		z-index: 2;
	}
section.tripadvisor_legal .image-back > img:nth-child(2){
	margin-left: -2%
}
section.tripadvisor_legal .image-back > a:nth-child(3){
    display: none;
}
section.tripadvisor_legal .image-back > a:last-child{
    width: 14rem;
    height: 14rem;
    position: absolute;
	z-index: 4;
    top: 40%;
    left: 50%;
    transform: translate(-50%, -50%);
    cursor: pointer;
}
section.tripadvisor_legal .image-back > a:last-child > img {
    width: 100%;
    height: 100%;
}

.aboutTextInfinite .swiper-wrapper {
    transition-timing-function: linear;;
    padding: 0;
    margin: 0;
}

#about-us .aboutTextInfinite .swiper-slide{
    color: #262626;
    font-size: 3rem;
    font-weight: 900;
    line-height: 120%; 
    letter-spacing:  0.09rem;
    padding: 2rem 0;
}
	.image-back-cloud{
		position: absolute;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		z-index: 1;
		opacity: 0.35;
		background-image: url('/wp-content/uploads/2024/01/Rectangle-34625029.png');
		background-position: center center;
		background-repeat: no-repeat;
		background-size: cover;
	}
	section.tripadvisor_legal .image-back:before{
		content: '';
		position: absolute;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		background: linear-gradient(180deg, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0.89) 13.17%, rgba(255, 255, 255, 0) 100%);
    	z-index: 2;
	}
	

/* =============================Responsive================================= */

@media screen and (max-width: 767px) {
	.image-back-cloud{
		display: none
	}
    #about-us .aboutTextInfinite .swiper-slide{
        font-size: 6.448rem;
        padding: 5.53rem 0;
    }
    #about-us .banner{
        height: 86.66667rem;

    }
    #about-us .banner .banner-content > h1{
        font-size: 8.4584rem;
        letter-spacing: 0.08453rem;
		margin-bottom: 3.2rem;
    }

    #about-us .banner .banner-content > p{
        width: 91.46667rem;
        font-size: 3.73333rem;
        letter-spacing: 0.00933rem;
    }
    #about-us .banner .banner-content{
        position: absolute;
        bottom: 4.27rem;
        left: 4.27rem;
        height: auto;
    }

    #about-us .about-us_map{
        flex-direction: column;
		padding-bottom: 0;
    }

    #about-us .about-us_map .content-left{
        width: auto;
        margin: 0;
    }
    #about-us .about-us_map .title{
        padding: 4.27rem;
        border-bottom: 0.5px solid #c5c5c5;
    }
    #about-us .about-us_map .title > span{
        font-size: 3.2rem;
        letter-spacing: 0.016rem;
    }

    #about-us .about-us_map .content-left > span{
        font-size: 3.73333rem;
        letter-spacing: 0.03733rem;
        border-bottom: 0.5px solid #c5c5c5;
        width: 100%;
        display: block;
        margin-bottom: 2.13rem;
        padding: 0 4.27rem 2.13rem;
    }
    #about-us .about-us_map .content-left > svg{
        display: none;
    }
    #about-us .about-us_map .content-left > p{
        width: 100%;
        font-size: 6.4rem;
        letter-spacing: 0.016rem;
        padding: 0 4.27rem;
    }

    #about-us .content-right{
        width: 100%;
    }
    #about-us .content-left .video-about-us{
        display: none;
    }
    #about-us .video-about-us{
        height: 56.21627rem;
    }
    #about-us .video-about-us > svg{
        width: 13.4912rem;
        height: 9.48373rem;
    }
    #about-us .about-us_map > .video-about-us:last-child{
        display: block;
    }
    #about-us .content-right > span{
        font-size: 2.32747rem;
        letter-spacing: 0.01173rem;
    }
    #about-us .content-right > span:nth-child(12),
    #about-us .content-right > span:nth-child(13){
        font-size: 2.32747rem;
        letter-spacing: 0.01173rem;
    }
    .content-about-us{
        margin-top: 16rem;
        padding: 0 4.27rem;
    }
    .content-about-us > .content-item{
        flex-direction: column;
        justify-content: flex-end;
        align-items: end;
    }
    .content-about-us > .content-item > .title{
        height: auto;
        padding-right: 0;
        width: 100%;
		padding-left: 0;
    }
    .content-about-us > .content-item > .title > div{
        justify-content: flex-end;
        margin-bottom: 2.13rem;
    }
    .content-about-us > .content-item > .title > div svg{
        display: none;
    }
    .tripadvisor_legal-item > div > .img{
        display: none;
    }
    .content-about-us > .content-item > .title > div p{
        width: 100%;
        font-size: 3.73333rem;
        line-height: 150%;
        letter-spacing: 0.00933rem;
        text-align: justify;
		padding-left: 7.6rem;
    }
    .content-about-us > .content-item > img{
        width: 100%;
		padding-left: 7.6rem;
        height: 49.06667rem;
    }
    .content-about-us > .content-item{
        border: none;
/*         position: relative; */
        margin-bottom: 10.67rem;
		background: #fff;
    }

    .content-about-us > .content-item > .title > span{
        font-size: 5.33333rem;
        line-height: 120%;
        letter-spacing: 0.01333rem;
        margin-bottom: 2.93rem;
    }
    .content-about-us > .content-item::before{
        content: "";
        position: absolute;
        left: 0;
        background: url("/wp-content/uploads/2024/05/Line-502.svg");
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        height: 100%;
        z-index: 10;
        width: 3rem;
        height: calc(100% - 10rem);
    }
    section.different{
        /* margin: 0 4.27rem; */
        display: flex;
        flex-direction: column;
        padding: 0;
    }
    section.different > div:first-child > h2{
        width: 100%;
        text-align: center;
        font-size: 6.4rem;
        letter-spacing: 0.016rem;
        padding: 0 7.2rem;
    }
    section.different > div:first-child{
        margin-bottom: 5.33rem;
    }
    section.different > .different-content{
        border: none !important;
        border-bottom : 1px dashed #A9A9A9;
        flex-direction: column;
    }
    section.different > .different-content > div:first-child{
        flex-direction: column;
        margin-right: 0;
        margin-bottom: 3.2rem;
    }
    section.different > .different-content > div:first-child >img{
        width: 12.8rem;
        height: 12.8rem;
		margin-right: 0;
		margin-bottom: 2.13rem;
    }
    section.different > .different-content > div:first-child > span{
        font-size: 4.26667rem;
        letter-spacing: 0.05333rem;
        width: 72.53333rem;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
    }
    section.different > .different-content > p{
        font-size: 3.73333rem;
        letter-spacing: 0.00933rem;
        width: 100%;
        align-self: stretch;
        text-align:center;
    }
    section.different > .different-content > p:nth-child(3){
        margin: 0;
        text-align: center;
		margin-top: 3.2rem;
    }
    section.different > .different-content{
        padding: 0 4.27rem 6.4rem !important;
        border-bottom:1px dashed #A9A9A9 !important;
    }
    section.different > .different-content:not(:nth-child(2)){
        padding-top: 6.4rem !important;
    }
    section.different > .different-content:last-child{
        border: none !important;
		padding-bottom: 16rem!important;
    }

    section.vision-mission{
        flex-direction: column-reverse;
        margin: 0;
        border: 0;
    }
    section.vision-mission > div:first-child{
        width: 100%;
    }
    section.vision-mission > .image{
        height: 77.06667rem;
		flex: auto;
    }
	 section.vision-mission > .image > img {
        width: 100%;
		 height: 100%;
		 object-fit: cover;
    }
    section.vision-mission > .image > div{
        right: 0;
        top: unset;
        height: unset;
        flex-direction: row;
    }
    section.vision-mission > .image > div span{
        writing-mode: horizontal-tb;
        text-orientation: unset;
        width: 50%;
        font-size: 3.73333rem;
    }
    section.vision-mission > div:first-child > div{
        font-size: 3.73333rem;
        line-height: 150%;
        letter-spacing: 0.00933rem;
    }
	section.vision-mission > div:first-child > div p:not(:first-child) {
		margin-top: 3.2rem;
	}
    section.vision-mission > div:first-child{
        margin-top: 5.53rem;
        padding: 0 4.27rem;
    }
    section.tripadvisor_legal{
        margin-top: 16rem;
    }
    section.tripadvisor_legal .tripadvisor_legal-item:first-child{
        margin-top: 0;
        flex-direction: column;
		margin-bottom: 4.27rem;
    }
    .tripadvisor_legal-item > div > span{
        font-size: 3.73333rem;
        letter-spacing: 0.03733rem;
        padding-bottom: 2.13rem;
        border-bottom: 1px solid #C5C5C5;
        font-weight: 700;
        width: 100%;
        display: block;
    }
    .tripadvisor_legal-item > div{
        width: 100%;
        
    }
    .tripadvisor_legal-item > div > h3{
        font-size: 6.4rem;
        font-weight: 800;
        letter-spacing: 0.016rem;
        margin-top: 2.13rem;
		margin-bottom: 5.33rem;
    }
    .tripadvisor_legal-item > div > svg{
        display: none;
    }
    .tripadvisor_legal-item > div > p{
        font-size: 3.73333rem;
        line-height: 150%;
        letter-spacing: 0.00933rem;
    }
	.tripadvisor_legal-item > div > p:not(:first-child) {
		margin-top: 3.2rem;
	}
    section.tripadvisor_legal .tripadvisor_legal-item{
        flex-direction: column;
        padding: 0 4.27rem;
    }
    .tripadvisor_legal-item:nth-child(2){
        margin-top: 16rem;
    }
    section.tripadvisor_legal .image-back{
        height: 61rem;
		margin-top: 25rem;
    }
	section.tripadvisor_legal .image-back > img:first-child, section.tripadvisor_legal .image-back > img:nth-child(2){
		width: 56%;
	}
    section.tripadvisor_legal .image-back > img:first-child, section.tripadvisor_legal .image-back > img:nth-child(2){
        height: 36.9712rem;
    }
    section.tripadvisor_legal .image-back > a:last-child{
        display: none;
    }
    section.tripadvisor_legal .image-back{
        align-items: end;
    }
    section.tripadvisor_legal .image-back > a:nth-child(3){
        display: block;
        position: absolute;
        z-index: 8;
        width: 46.13333rem;
        height: 46.13333rem;
        top: 15%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
    section.different > div:first-child > .line{
        display: none;
    }
    section.different > .different-content > svg{
        display: none;
    }
    #about-us .img_trip_mb{
        display: flex;
        height: 12.8rem;
        padding: 0rem 3.2rem;
        border: 1px solid #000;
        background: #FFF;
        width: fit-content;
        margin-left: 4.27rem;
        margin-top: 4.27rem;
        margin-bottom: 16rem;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    #about-us .img_trip_mb > img {
        width: 29.86667rem;
        height: 6.4rem;
    }
}
	
	@media screen and (min-width: 768px) and (max-width: 1023px){
		#about-us .banner .banner-content > p,
		#about-us .about-us_map .title > span,
		#about-us .about-us_map .content-left > span,
		.content-about-us > .content-item > .title > div p,
		section.different > .different-content > p,
		section.vision-mission > div:first-child > div,
		.tripadvisor_legal-item > div > span,
		.tripadvisor_legal-item > div > p{
			font-size: 1.3rem;
		}
		.content-about-us > .content-item > .title{
			overflow: auto;
		}
		section.vision-mission > div:first-child > div{
			height: 28rem;
			overflow: auto;
		}
	}
</style>

<div id="about-us">
            <section class="banner banner-trigger">
                <div class="banner-content">
					<?php 
						$banner = get_field('banner');
					?>
                    <h1><?php echo($banner['heading']);?></h1>
                    <p class="description">
                        <?php echo($banner['description']);?>
                    </p>
                </div>
                <div class="overlay-banner"></div>
                <img src="<?php echo esc_url($banner['background']); ?>" alt="banner" class="banner">
            </section>
            <main>
				<?php 
					$description = get_field('description');
				?>
                <section class="about-us_map">
                    <div class="content-left">
                        <div class="title">
                            <span><a href="/">Vietnam Motorbike Tours &nbsp; /</a></span>
                            <span>&nbsp; About us</span>
                        </div>
                        <span> <?php echo($description['sub_title']);?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="865" height="16" viewBox="0 0 865 16" fill="none">
                            <path d="M864.707 8.70711C865.098 8.31658 865.098 7.68342 864.707 7.29289L858.343 0.928932C857.953 0.538408 857.319 0.538408 856.929 0.928932C856.538 1.31946 856.538 1.95262 856.929 2.34315L862.586 8L856.929 13.6569C856.538 14.0474 856.538 14.6805 856.929 15.0711C857.319 15.4616 857.953 15.4616 858.343 15.0711L864.707 8.70711ZM0 9H864V7H0V9Z" fill="#6A6A6A"/>
                        </svg>
                        <p><?php echo($description['title']);?></p>
                        <div class="video-about-us">
							<div class="youtube-video" data-video-id="<?php echo($description['link_video']);?>" data-src="https://www.youtube.com/embed/<?php echo($description['link_video']);?>?autoplay=1&loop=1&playlist=<?php echo($description['link_video']);?>">
							  <!-- Placeholder content or thumbnail image -->
							  <img src="https://i.ytimg.com/vi/<?php echo($description['link_video']);?>/maxresdefault.jpg" alt="Video Thumbnail">
							                            <svg xmlns="http://www.w3.org/2000/svg" width="61" height="43" viewBox="0 0 61 43" fill="none">
                                <rect x="19.4062" y="11.2148" width="21.5991" height="21.5991" fill="white"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M50.844 42.4282H9.69809C4.42 42.4282 0.101562 38.0925 0.101562 32.7932V10.3352C0.101562 5.03594 4.42 0.700195 9.69809 0.700195H50.844C56.1221 0.700195 60.4405 5.03594 60.4405 10.3352V32.7932C60.4405 38.0925 56.1221 42.4282 50.844 42.4282ZM23.388 13.3537V31.1748L38.9864 22.1146L23.388 13.3537Z" fill="#E43535"/>
                            </svg>
							</div>
                        </div>
                    </div>
                    <div class="content-right">
                        <img src="/wp-content/uploads/2024/01/Property-1Group-1000004112.svg">
						<a href="/amazing-destination/sapa-motorbike-tours-and-more/">SaPa</a>
						<a href="/amazing-destination/why-ha-giang-loop-tour-is-a-must-do/">Ha Giang</a>
						<a href="/amazing-destination/cao-bang-motorbike-northeast-vietnam/">Cao Bang</a>
						<a href="/amazing-destination/hanoi-motorbike-ride/">Ha Noi Capital</a>
						<a href="/amazing-destination/hue-ancient-capital-of-vietnam/">Hue</a>
						<a href="/amazing-destination/hoi-an-vietnam/">Hoi An</a>
						<a href="/amazing-destination/central-highlands-vietnam-offroad-motorcycle-ride-vietnam/">Central Highland <br> (Tay Nguyen)</a>
						<a href="/amazing-destination/the-ho-chi-minh-trail-motorbike-ride-from-north-to-south-vietnam/">Ho Chi Minh City</a>
						<a href="/amazing-destination/mekong-delta-south-vietnam-peaceful-land-with-rich-history-culture/">Mekong Delta</a>
						<a href="/amazing-destination/the-ho-chi-minh-trail-motorbike-ride-from-north-to-south-vietnam/">Ho Chi Minh trail</a>
						<span>Hoang Sa islands <br> (Vietnam)</span>
						<span>Truong Sa islands <br> (Vietnam)</span>
                    </div>
                    <div class="video-about-us">
							<div class="youtube-video" data-video-id="<?php echo($description['link_video']);?>" data-src="https://www.youtube.com/embed/<?php echo($description['link_video']);?>?autoplay=1&loop=1&playlist=<?php echo($description['link_video']);?>">
							  <!-- Placeholder content or thumbnail image -->
							  <img src="https://i.ytimg.com/vi/<?php echo($description['link_video']);?>/maxresdefault.jpg" alt="Video Thumbnail">
								<svg xmlns="http://www.w3.org/2000/svg" width="61" height="43" viewBox="0 0 61 43" fill="none">
                                <rect x="19.4062" y="11.2148" width="21.5991" height="21.5991" fill="white"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M50.844 42.4282H9.69809C4.42 42.4282 0.101562 38.0925 0.101562 32.7932V10.3352C0.101562 5.03594 4.42 0.700195 9.69809 0.700195H50.844C56.1221 0.700195 60.4405 5.03594 60.4405 10.3352V32.7932C60.4405 38.0925 56.1221 42.4282 50.844 42.4282ZM23.388 13.3537V31.1748L38.9864 22.1146L23.388 13.3537Z" fill="#E43535"/>
                            </svg>
							</div>
                        </div>
                </section>

                <section class="content-about-us">
					<?php 
						foreach($description["content"] as $content){
							?>
							<div class="content-item">
								<div class="title">
									<span><?php echo $content["content_title"] ?></span>
									<div>
										<svg xmlns="http://www.w3.org/2000/svg" width="15" height="285" viewBox="0 0 15 285" fill="none">
											<path d="M6.79291 284.707C7.18343 285.098 7.81659 285.098 8.20712 284.707L14.5711 278.343C14.9616 277.953 14.9616 277.319 14.5711 276.929C14.1806 276.538 13.5474 276.538 13.1569 276.929L7.50001 282.586L1.84316 276.929C1.45263 276.538 0.819469 276.538 0.428944 276.929C0.0384199 277.319 0.03842 277.953 0.428944 278.343L6.79291 284.707ZM6.5 4.37114e-08L6.5 2.95833L8.5 2.95833L8.5 -4.37114e-08L6.5 4.37114e-08ZM6.5 8.875L6.5 14.7917L8.5 14.7917L8.5 8.875L6.5 8.875ZM6.5 20.7083L6.5 26.625L8.5 26.625L8.5 20.7083L6.5 20.7083ZM6.5 32.5417L6.5 38.4583L8.5 38.4583L8.5 32.5417L6.5 32.5417ZM6.5 44.375L6.5 50.2917L8.5 50.2917L8.5 44.375L6.5 44.375ZM6.5 56.2083L6.5 62.125L8.5 62.125L8.5 56.2083L6.5 56.2083ZM6.5 68.0417L6.5 73.9583L8.5 73.9583L8.5 68.0417L6.5 68.0417ZM6.5 79.875L6.5 85.7917L8.5 85.7917L8.5 79.875L6.5 79.875ZM6.5 91.7083L6.5 97.625L8.5 97.625L8.5 91.7083L6.5 91.7083ZM6.5 103.542L6.5 109.458L8.5 109.458L8.5 103.542L6.5 103.542ZM6.50001 115.375L6.50001 121.292L8.50001 121.292L8.50001 115.375L6.50001 115.375ZM6.50001 127.208L6.50001 133.125L8.50001 133.125L8.50001 127.208L6.50001 127.208ZM6.50001 139.042L6.50001 144.958L8.50001 144.958L8.50001 139.042L6.50001 139.042ZM6.50001 150.875L6.50001 156.792L8.50001 156.792L8.50001 150.875L6.50001 150.875ZM6.50001 162.708L6.50001 168.625L8.50001 168.625L8.50001 162.708L6.50001 162.708ZM6.50001 174.542L6.50001 180.458L8.50001 180.458L8.50001 174.542L6.50001 174.542ZM6.50001 186.375L6.50001 192.292L8.50001 192.292L8.50001 186.375L6.50001 186.375ZM6.50001 198.208L6.50001 204.125L8.50001 204.125L8.50001 198.208L6.50001 198.208ZM6.50001 210.042L6.50001 215.958L8.50001 215.958L8.50001 210.042L6.50001 210.042ZM6.50001 221.875L6.50001 227.792L8.50001 227.792L8.50001 221.875L6.50001 221.875ZM6.50001 233.708L6.50001 239.625L8.50001 239.625L8.50001 233.708L6.50001 233.708ZM6.50001 245.542L6.50001 251.458L8.50001 251.458L8.50001 245.542L6.50001 245.542ZM6.50001 257.375L6.50001 263.292L8.50001 263.292L8.50001 257.375L6.50001 257.375ZM6.50001 269.208L6.50001 275.125L8.50001 275.125L8.50001 269.208L6.50001 269.208ZM6.50001 281.042L6.50001 284L8.50001 284L8.50001 281.042L6.50001 281.042Z" fill="#C5C5C5"/>
										</svg>
										<p><?php echo $content["content_description"] ?></p>
									</div>
								</div>
								<img src="<?php echo esc_url($content['image']); ?>" alt="image">
							</div>
					<?php }?>
                </section>


                <section class="different">
					<?php 
						$make_different = get_field('make_different');
					?>
                    <div>
                        <h2><?php echo $make_different["heading"] ?></h2>
                        <div class="line"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 8 8" fill="none">
                            <circle cx="4" cy="4" r="4" fill="#A9A9A9"/>
                        </svg>
                    </div>
             	<?php 
						foreach($make_different["list_different_content"] as $list_different_content){
							?>
                    	<div class="different-content">
							<div>
								<img src="<?php echo esc_url($list_different_content['icon']); ?>" alt="image">
								<span><?php echo $list_different_content["title"] ?></span>
							</div>
							<p><?php echo $list_different_content["description1"] ?></p>
							<p><?php echo $list_different_content["description2"] ?></p>
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
								<path d="M19 9L12 16L5 9" stroke="#A9A9A9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
                    	</div>
                    <?php }?>
                </section>

                <section class="vision-mission">
					<?php 
						$mission_vision = get_field('mission_vision');
					?>
                    <div>
                        <div class="content-vision">
                            <?php echo $mission_vision["desc_vision"] ?>
                        </div>
    
                        <div class="content-mission">
                            <?php echo $mission_vision["desc_mission"] ?>
                        </div>
                    </div>

                    <div class="image">
                        <img class="img-vision" src="<?php echo esc_url($mission_vision['image']); ?>" alt="image">
						<img class="img-mission" src="<?php echo esc_url($mission_vision['image_vision']); ?>" alt="image">
                        <div>
                            <span><?php echo $mission_vision["title_vision"] ?></span>
                            <span><?php echo $mission_vision["title_mission"] ?></span>
                        </div>
                    </div>
                </section>

                <section class="tripadvisor_legal">
					<?php 
						$legal_tripadvisor = get_field('legal_tripadvisor');
					?>
                    <div class="tripadvisor_legal-item">
                        <div>
                            <span><?php echo $legal_tripadvisor["subtitle1"] ?></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="689" height="16" viewBox="0 0 689 16" fill="none">
                                <path d="M688.707 8.70711C689.098 8.31658 689.098 7.68342 688.707 7.29289L682.343 0.928932C681.953 0.538408 681.319 0.538408 680.929 0.928932C680.538 1.31946 680.538 1.95262 680.929 2.34315L686.586 8L680.929 13.6569C680.538 14.0474 680.538 14.6805 680.929 15.0711C681.319 15.4616 681.953 15.4616 682.343 15.0711L688.707 8.70711ZM0 9H688V7H0V9Z" fill="#C5C5C5"/>
                            </svg>
                            <h3><?php echo $legal_tripadvisor["title1"] ?></h3>
                            <a href="https://www.tripadvisor.com.vn/Attraction_Review-g293924-d5566628-Reviews-Vietnam_Motorbike_Tour_Expert-Hanoi.html" target="_blank" rel="nofollow" class="img">
                                <img src="/wp-content/uploads/2024/05/image-1815.jpg" alt="img">
                            </a>
                        </div>
                        <div><?php echo $legal_tripadvisor["description1"] ?></div>
                    </div>
                    <a href="https://www.tripadvisor.com.vn/Attraction_Review-g293924-d5566628-Reviews-Vietnam_Motorbike_Tour_Expert-Hanoi.html" target="_blank" rel="nofollow" class="img_trip_mb">
                        <img src="/wp-content/uploads/2024/05/image-1815.jpg" alt="img">
                    </a>

                    <div class="tripadvisor_legal-item">
                        <div>
                            <span><?php echo $legal_tripadvisor["subtitle2"] ?></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="689" height="16" viewBox="0 0 689 16" fill="none">
                                <path d="M688.707 8.70711C689.098 8.31658 689.098 7.68342 688.707 7.29289L682.343 0.928932C681.953 0.538408 681.319 0.538408 680.929 0.928932C680.538 1.31946 680.538 1.95262 680.929 2.34315L686.586 8L680.929 13.6569C680.538 14.0474 680.538 14.6805 680.929 15.0711C681.319 15.4616 681.953 15.4616 682.343 15.0711L688.707 8.70711ZM0 9H688V7H0V9Z" fill="#C5C5C5"/>
                            </svg>
                            <h3><?php echo $legal_tripadvisor["title2"] ?></h3>
                        </div>
                        <div><?php echo $legal_tripadvisor["description2"] ?></div>
                    </div>

                    <div class="image-back">
                        <img src="/wp-content/uploads/2024/05/91-1.jpg" alt="image">
                        <img class="img2" src="/wp-content/uploads/2024/05/90-2.jpg" alt="image">
                        <a href="/">
							<img src="/wp-content/uploads/2024/05/Frame-1000005552-1.svg" alt="image">
						</a>
						<div class="image-back-cloud">
						</div>
						<a href="/">
                            <img src="/wp-content/uploads/2024/05/Frame-1000005552.svg" alt="">
                        </a>
                    </div>
                </section>
                <div class="swiper aboutTextInfinite">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide"> 1ST RANKED ON TRIPADVISOR </div>
                        <div class="swiper-slide"> 1ST RANKED ON TRIPADVISOR </div>
                        <div class="swiper-slide"> 1ST RANKED ON TRIPADVISOR </div>
                        <div class="swiper-slide"> 1ST RANKED ON TRIPADVISOR </div>
                    </div>
                </div>
            </main>
        </div>


        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/ScrollTrigger.min.js"></script>
        <script>
			
			// 			handle back to home

			let imgDefaultPc = document.querySelector("section.tripadvisor_legal .image-back > a:last-child > img")
			window.addEventListener("mouseover",(e)=>{
				if(e.target == imgDefaultPc){
					imgDefaultPc.src = "/wp-content/uploads/2024/05/Frame-1000005552-1.svg"
				}else{
					imgDefaultPc.src = "/wp-content/uploads/2024/05/Frame-1000005552.svg"
				}
			})
	
			window.addEventListener("DOMContentLoaded", () => {
				var youtubeVideos = document.querySelectorAll('.youtube-video');
				const btnPlayIf = document.querySelectorAll('.youtube-video svg')
				youtubeVideos.forEach(function (video,index) {
					if(btnPlayIf[index]){
						btnPlayIf[index].addEventListener('click', function () {
						var videoId = video.dataset.videoId;
						var iframe = createYouTubePlayer(videoId);

						video.innerHTML = ''; // Remove placeholder content
						video.appendChild(iframe);
					  });
					}
				});

			  function createYouTubePlayer(videoId) {
				var iframe = document.createElement('iframe');
				iframe.setAttribute('src', 'https://www.youtube.com/embed/' + videoId + '?autoplay=1&loop=1&playlist=' + videoId);
				iframe.setAttribute('frameborder', '0');
				iframe.setAttribute('allow', 'autoplay; encrypted-media');
				iframe.setAttribute('allowfullscreen', '');

				return iframe;
			  }

			  // Asynchronously load the YouTube Player API script
			  var tag = document.createElement('script');
			  tag.src = 'https://www.youtube.com/iframe_api';
			  var firstScriptTag = document.getElementsByTagName('script')[0];
			  firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
			// handle change map
			const imgMapChange = document.querySelector("#about-us .content-right > img");
			const mapHoverContainer = document.querySelector("#about-us .content-right");
			const listMap = [
					"/wp-content/uploads/2024/01/blSapa.svg",
					"/wp-content/uploads/2024/01/blHaGiang.svg",
					"/wp-content/uploads/2024/01/blCaoBang.svg",
					"/wp-content/uploads/2024/01/blHaNoiC.svg",
					"/wp-content/uploads/2024/01/blHue.svg",
					"/wp-content/uploads/2024/01/blHoiAn.svg",
					"/wp-content/uploads/2024/01/blTayNguyen.svg",
					"/wp-content/uploads/2024/01/blHCM.svg",
					"/wp-content/uploads/2024/01/blMekong.svg",
					"/wp-content/uploads/2024/01/Property-1Group-1000004112-1.svg"
				]

			const handleMapChange = (index) => {
				imgMapChange.src = listMap[index];
			};

			const handleDefaultMap = () => {
				imgMapChange.src = "/wp-content/uploads/2024/05/Property-1Group-1000004112.svg";
			};

			const mapHover = document.querySelectorAll("#about-us .content-right > a");

			if (window.innerWidth < 768) {
				mapHoverContainer.addEventListener('click', (e) => {
					const index = Array.from(mapHover).indexOf(e.target);
					if (index !== -1) {
						handleMapChange(index);
					}
				});
			}

			mapHoverContainer.addEventListener("mouseover", (e) => {
				const index = Array.from(mapHover).indexOf(e.target);
				if (index !== -1) {
					handleMapChange(index);
				} else {
					handleDefaultMap();
				}
			});

		});

            



            // handle change content vision & mission

            const vision = document.querySelector("section.vision-mission > .image > div span:first-child")
            const mission = document.querySelector("section.vision-mission > .image > div span:last-child")
            const content_vision = document.querySelector("section.vision-mission .content-vision")
            const content_mission = document.querySelector("section.vision-mission .content-mission")
            const box_content = document.querySelector("section.vision-mission > div:first-child")
			const img_mission = document.querySelector("section.vision-mission > .image > img.img-vision")
			const img_vision = document.querySelector("section.vision-mission > .image > img.img-mission")
            box_content.style.height = content_mission.offsetHeight + "px"
            vision.addEventListener("click",() => {
                content_mission.style.opacity = '0'
                content_mission.style.visibility = 'hidden'
                content_vision.style.opacity = '1'
                content_vision.style.visibility = 'visible'
                vision.style.background = "#fff"
                vision.style.color = "#262626"
                mission.style.background = "rgba(0, 0, 0, 0.56)"
                mission.style.color = "#fff"
				img_vision.style.display = 'block'
				img_mission.style.display = 'none'
                box_content.style.height = content_vision.offsetHeight + "px"
            })

            mission.addEventListener("click",() => {
                content_mission.style.opacity = '1'
                content_mission.style.visibility = 'visible'
                content_vision.style.opacity = '0'
                content_vision.style.visibility = 'hidden'
                mission.style.background = "#fff"
                mission.style.color = "#262626"
                vision.style.background = "rgba(0, 0, 0, 0.56)"
                vision.style.color = "#fff"
				img_vision.style.display = 'none'
				img_mission.style.display = 'block'
                box_content.style.height = content_mission.offsetHeight + "px"
            })
			


            var aboutTextInfinite = new Swiper(".aboutTextInfinite", {
                loop: true,
                allowTouchMove: false,
                speed: 12000,
                autoplay: {
                    delay: 0,
                },
                breakpoints: {
                    240: {
                        slidesPerView: 0.7,
                    },
                    768: {
                        slidesPerView: 1.2,
                    }
                }
            });

        </script>
<?php
get_footer();
?>