<?php
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
// wp_enqueue_style('ourBikes', get_theme_file_uri() . '/assets/css/ourBikes.css');
get_header();
?>
<style>
	#ourbike{
		position: relative;
		width: 100%;
		height: 23rem;
	}

	#ourbike .banner {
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
	#ourbike .banner-content{
		display: flex;
		flex-direction: column;
		justify-content: center;
		align-items: center;
		height: 100%;
	}
	#ourbike .banner-content > h1 {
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
	}
	#ourbike .banner-content > .description{
		width: 35.5625rem;
		position: relative;
		z-index: 3;
		color: #FFF;
		font-size: 1rem;
		line-height: 120%; 
		letter-spacing: 0.0125rem;
		text-align: center;
	}
	#ourbike > .overlay-banner {
		background: linear-gradient(180deg, rgba(2, 2, 2, 0.18) 28.31%, rgba(2, 2, 2, 0.80) 100%);
		position: absolute;
		inset: 0;
		width: 100%;
		z-index: 1;
	}
	#slide-bikes{
		overflow: hidden;
	}
	#slide-bikes .title{
		display: flex;
		padding: 0.81rem 6.25rem;
		margin-bottom: 2.5rem;
	}
	#slide-bikes .title > span{
		color:  #828282;
		font-size: 0.75rem;
		font-weight: 700;
		line-height: 120%;
		letter-spacing: 0.00375rem;
	}
	#slide-bikes .title > span:last-child{
		color: #262626;
	}

	#slide-bikes .swiper-bikes{
		padding: 0 6.25rem;
	}

	/* #slide-bikes .swiper-slide{
	border: 1px solid red;
	height: 300px;
	display: flex;
	padding-right: 1.5rem;
	} */

	#slide-bikes  .btn-next-bike,
	#slide-bikes  .btn-prev-bike{
		width: 2.5rem;
		height: 2.5rem;
		border-radius: 50%;
		border: 1.4px solid #000;
		display: flex;
		justify-content: center;
		align-items: center;
		bottom: -2rem;

	}
	#slide-bikes  .btn-next-bike svg,
	#slide-bikes  .btn-prev-bike svg{
		width: 1.25rem;
		height: 1.25rem;
	}
	#slide-bikes  .btn-next-bike{
		left: 51%;
	}
	#slide-bikes  .btn-prev-bike{
		left: 46%;
	}
	#slide-bikes .swiper-slide-bike{
		position: relative;
	}
	#slide-bikes .btn-actions{
		display: flex;
		justify-content: center;
		flex-direction: row-reverse;
		align-items: center;
		gap: 2rem;
		margin-top: 2rem;
	}

	#compare-bike{
		margin: 6.25rem 0;
	}
	#compare-bike .infomation-top{
		display: flex;
		padding: 1.5rem 0;
		border-bottom: 1px dashed #c5c5c5;
		border-top: 1px dashed #c5c5c5;
	}
	#compare-bike .infomation-top .title{
		margin-right: 8.44rem;
		margin-left: 6.25rem;
	}
	#compare-bike .infomation-top .title > h2{
		color:  #262626;
		font-size: 3rem;
		font-weight: 700;
		line-height: 120%; 
	}   
	#compare-bike .infomation-top .title > span {
		color:  #262626;
		font-size: 1.25rem;
		font-weight: 700;
		line-height: 120%; 
	}

	#compare-bike .list-bike{
		display: flex;
	}
	#compare-bike .list-bike > .bike-item{
		margin-right: 8.44rem;
		display: flex;
		flex-direction: column;
		position: relative;
		background: #F8F8F8;
	}

	.bike-item > .add_item_box{
		position: absolute;
		z-index: 10;
		top: 0;
		width: 100%;
		height: 100%;
		background: #F8F8F8;
		display: flex;
		justify-content: center;
		align-items: center;
		flex-direction: column;
		opacity: 0;
		visibility: hidden;
	}
	.bike-item > .add_item_box > span {
		color: #262626;
		text-align: center;
		font-size: 1rem;
		font-weight: 700;
		line-height: 120%;
		letter-spacing: 0.0125rem;
		margin-top: 1.25rem;
	}
	.bike-item > .add_item_box > .add_icon {
		width: 4.375rem;
		height: 4.375rem;
		display: flex;
		justify-content: center;
		align-items: center;
		border-radius: 50%;
		background: var(--greyscaletext-0, #FFF);
		cursor: pointer;
		transition: all 0.3s;
	}
	.bike-item > .add_item_box > .add_icon:hover{
		background: var(--greyscaletext-0, #262626);
	}
	.bike-item > .add_item_box > .add_icon:hover > svg path{
		stroke: #fff;
	}
	.add_item_box > .add_icon > svg {
		width: 1.5rem;
		height: 1.5rem;
		transition: all 0.3s;
	}
	#compare-bike .list-bike > .bike-item > img {
		width: 13.3125rem;
		height: 13.3125rem;
		object-fit: contain;
	}
	#compare-bike .list-bike > .bike-item > .name{
		display: flex;
		width: 13.3125rem;
		padding: 0.5rem 0.75rem;
		align-items: center;
		background:  #262626;
		color: #fff
	}
	#compare-bike .popup-bike{
		position: fixed;
		top: 50%;
		left: 50%;
		transform: translate(-50%,-50%);
		opacity: 0;
		visibility: hidden;
		z-index: 11;
		width: 100vw;
		height: 100vh;
		display: flex;
		justify-content: center;
		align-items: center;
		background-color: rgba(0,0,0,0.4);
	}
	#compare-bike .popup-bike > div {
		width: 44rem;
		display: inline-flex;
		padding: 1rem;
		align-items: flex-start;
		background: var(--BACKGROUND-ELEVATION-5, #FFF);
		border: 1px solid red;

	}
	#compare-bike .list-bike > .bike-item .close-btn{
		display: flex;
		width: 1.75rem;
		height: 1.75rem;
		padding: 0.4375rem;
		justify-content: center;
		align-items: center;
		background-color: #262626;
		position: absolute;
		top: 0;
		right: 0;
		cursor: pointer;

	}
	#compare-bike .list-bike > .bike-item .close-btn svg,
	#compare-bike .list-bike > .bike-item  .edit-btn svg{
		width: 0.875rem;
		height: 0.875rem;
	}
	.list-bike > .bike-item  .edit-btn{
		display: flex;
		width: 1.75rem;
		height: 1.75rem;
		padding: 0.4375rem;
		justify-content: center;
		align-items: center;
		border: 1px solid  #262626;
		position: absolute;
		top: 1.75rem;
		right: 0;
		cursor: pointer;
	}

	#compare-bike .infomation-compare-bottom{
		margin: 2rem 6.25rem 0;
	}
	#compare-bike .infomation-compare-bottom .compare-index{
		display: flex;
		justify-content: space-between;
		align-items: center;
		padding-bottom: 0.75rem;
		margin-bottom: 1.25rem;
		border-bottom: 1px solid #F1F1F1;
	}
	#compare-bike .infomation-compare-bottom .compare-index > span {
		color:  #262626;
		font-size: 1rem;
		line-height: 120%;
		letter-spacing: 0.0125rem;

	}
	#compare-bike .infomation-compare-bottom .compare-index > span:first-child{
		font-weight: 700;
		width: 20.5rem;
		margin-right: 1.5rem;
	}
	#compare-bike .infomation-compare-bottom .compare-index > div {
		display: flex;
		justify-content: space-between;
		width: calc(100% - 20.5rem - 1.5rem);
	}
	#compare-bike .infomation-compare-bottom .compare-index > div > span {
		width: 18.5rem;
	}

	#ride-with-us{
		padding: 0 6.25rem 6.25rem 6.25rem;
	}
	#ride-with-us > h3 {
		text-align: center;
		color:  #1A1A1A;
		font-size: 2.25rem;
		font-weight: 900;
		line-height: 110%;
		letter-spacing: 0.0225rem;
		margin-bottom: 2rem;
	}

	.tourListRide .swiper-slide{
		border: 1px solid #000;
		height: 31.75rem;
	}

	.popup-bike .bike-item-popup{
		width: 13.3rem;
		height: 15.5rem;
		display: flex;
		flex-direction: column;
		align-items: center;
		background-color: #F8F8F8;
		margin-right: 1rem;
		position: relative;
	}
	.bike-item-popup .switch_item_box{
		position: absolute;
		z-index: 10;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		display: flex;
		width: 6.25rem;
		height: 6.25rem;
		padding: 2.125rem;
		justify-content: center;
		align-items: center;
		flex-shrink: 0;
		border-radius: 50%;
		background: rgba(249, 101, 21, 0.80);
		backdrop-filter: blur(2.5px);
		opacity: 0;
		visibility: hidden;
		transition: all 0.3s;
	}
	.popup-bike .bike-item-popup:hover .switch_item_box{
		opacity: 1;
		visibility: visible;
	}
	.bike-item-popup .switch_item_box svg {
		width: 2rem;
		height: 2rem;
	}
	.popup-bike .bike-item-popup > img {
		height: 13.3125rem;
		width: 100%;
		object-fit: contain;
	}
	.popup-bike .bike-item-popup > .name {
		width: 100%;
		display: flex;
		padding: 0.5rem 0.75rem;
		align-items: center;
		background: var(--greyscaletext-80, #262626);
		color: var(--greyscaletext-0, #FFF);
		font-size: 1rem;
		font-weight: 700;
		line-height: 120%;
		letter-spacing: 0.0125rem;
	}
	@media screen and (max-width : 767px) {
		#ourbike{
			height: 86.66667rem;
		}
		#ourbike .banner-content{
			justify-content: flex-end;
			padding: 4.27rem;
		}
		#ourbike .banner-content > h1{
			font-size: 8.4584rem;
			letter-spacing: 0.08453rem;
			margin-bottom: 3.2rem;
		}
		#ourbike .banner-content > .description{
			font-size: 3.73333rem;
			letter-spacing: 0.00933rem;
			width: 100%;
		}
		#slide-bikes .title{
			padding: 4.27rem;
			margin-bottom: 0;
			border-bottom: 0.5px solid #C5C5C5;
		}
		#slide-bikes .title > span{
			font-size: 3.2rem;
			letter-spacing: 0.016rem;
		}
		.ourMotobikeSwiper{
			margin-top: 4.27rem !important;
		}
		#compare-bike .infomation-top{
			border: none;
			flex-direction: column;
			justify-content: center;
			align-items: center;
		}
		#compare-bike .infomation-top .title{
			margin: 0;
			margin-bottom: 5.33rem;
		}
		#compare-bike .infomation-top .title > h2{
			font-size: 6.4rem;
			margin-bottom: 1.07rem;
			text-align: center;
		}
		#compare-bike .infomation-top .title > span{
			font-size: 3.73333rem;
			letter-spacing: 0.03733rem;
			text-align: center;
		}
		#compare-bike .list-bike{
			width: 100%;
			padding: 0 4.27rem;
		}
		#compare-bike .list-bike > .bike-item{
			width: 29.9995rem;
			margin-right: 0.8rem;
			border: 1px solid #262626;
		}
		#compare-bike .list-bike > .bike-item .close-btn{
			position: relative;
			background: transparent;
			top: unset;
			right: unset;
			order: -1;
			width: 100%;
			display: flex;
			height: 8.53387rem;
			padding: 2.13333rem 0rem 2.1336rem 0rem;
			justify-content: center;
			align-items: center;
		}
		#compare-bike .list-bike > .bike-item .close-btn svg,
		#compare-bike .list-bike > .bike-item .edit-btn svg {
			width: 4.26693rem;
			height: 4.26693rem;
		}
		#compare-bike .list-bike > .bike-item .close-btn svg path {
			stroke: #262626;
		}
		#compare-bike .list-bike > .bike-item > img{
			width: 100%;
			height: 29.9552rem;
			border-top: 1px solid #262626;
			border-bottom: 1px solid #262626;
		}
		.list-bike > .bike-item .edit-btn{
			position: relative;
			background: transparent;
			top: unset;
			right: unset;
			height: 12.8rem;
			padding: 4.1776rem 0rem 4.35547rem 0rem;
			justify-content: center;
			align-items: center;
			width: 100%;
		}
		#compare-bike .list-bike > .bike-item > .name{
			width: 100%;
			text-align: center;
			justify-content: center;
			padding: 1.6rem 2.13rem;
			font-size: 3.2rem;
			letter-spacing: 0.016rem;
			font-weight: 800;
		}
		#compare-bike .infomation-top{
			padding: 0;
			margin-bottom: 5.33rem;
		}
		#compare-bike .infomation-compare-bottom .compare-index{
			flex-direction: column;
			justify-content: start;
			align-items: flex-start;
			padding-bottom: 2.13rem;
			border-bottom: 1px solid #F1F1F1;
			margin-bottom: 3.2rem;
		}
		#compare-bike .infomation-compare-bottom .compare-index > span:first-child{
			font-size: 3.73333rem;
			font-weight: 800;
			letter-spacing: 0.03733rem;
			width: 100%;
			margin-bottom: 2.13rem;
		}
		#compare-bike .infomation-compare-bottom .compare-index > div > span{
			width: auto;
			font-size: 3.73333rem;
			letter-spacing: 0.03733rem;
		}
		#compare-bike .infomation-compare-bottom .compare-index > div{
			width: 100%;
		}
	}

	.ourMotobikeSwiper{
		width: 87.5rem;
		margin: 0 auto;
		margin-top: 1.87rem;
		padding: 0 1.5rem;
		padding-right: 0.2rem !important;
		padding-bottom: 4.5rem !important;
		z-index: 2;
		position: relative;
	}
	.our-motobike-slide-title{
		display: flex;
		align-items: center;
		border-bottom: 1px solid #262626;
	}
	.our-motobike-slide-title img{
		width: 6.1875rem;
		padding: 0 1.55rem;
		height: 2.625rem;
		object-fit: contain;
	}
	.our-motobike-slide-title h3{
		min-height: 6.1875rem;
		display: flex;
		justify-content: center;
		align-items: center;
		color: #222;
		text-align: center;
		font-family: 'Trip Sans';
		font-size: 1.25rem;
		font-style: normal;
		font-weight: 800;
		line-height: 120%; /* 1.5rem */
		border-left: 1px solid #262626;
		flex-grow: 1;
	}
	.our-motobike-slide-picture{
		width: 22.4375rem;
		height: 20.125rem;
		position: relative;
	}
	.our-motobike-slide-picture img{
		width: 100%;
		height: 100%;
	}
	.our-motobike-slide-picture>img:first-child{
		object-fit: contain;
	}
	.our-motobike-slide-picture-hover{
		position: absolute;
		top: 0;
		left: 0;
		opacity: 0;
		width: 100%;
		height: 100%;
		object-fit: cover;
		background: #fff;
		transition: all 300ms;
	}
	.our-motobike-slide-picture:hover .our-motobike-slide-picture-hover{
		opacity: 1;
	}
	.our-motobike-slide-right ul{
		list-style-type: none;
		color: #222;
		font-family: 'Trip Sans';
		font-size: 0.875rem;
		font-style: normal;
		font-weight: 700;
		line-height: 120%; /* 1.05rem */
		letter-spacing: 0.00875rem;
		flex-grow: 1;
		margin: 0;
		padding: 1rem;
	}
	.our-motobike-slide-right ul li{
		padding-left: 1.75rem;
		position: relative;
	}
	.our-motobike-slide-right ul li:not(:first-child){
		margin-top: 0.84rem;
	}
	.our-motobike-slide-right ul li::before{
		content: '';
		display: inline-block;
		width: 1.25rem;
		height: 1.25rem;
		background: url('https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/Circle_Check.svg');
		background-repeat: no-repeat;
		background-position: center center;
		background-size: contain;
		position: absolute;
		top: 0;
		left: 0;

	}
	.contact-btn{
		width: 50%;
		height: 2.875rem;
		color: #262626;
		border: 0px;
		border-top: 1px solid #262626;
		border-right: 1px solid #262626;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		background: transparent;
		transition: all 300ms;
	}
	.contact-btn svg{
		width: 1rem;
		height: auto;
		margin-left: 0.5rem;
	}
	.detail-btn{
		width: 50%;
		height: 2.875rem;
		color: #262626;
		border: 0px;
		border-top: 1px solid #262626;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		background: transparent;
		transition: all 300ms;
	}
	.detail-btn svg{
		width: 1rem;
		height: auto;
		margin-left: 0.5rem;
	}
	.detail-btn path{
		transition: all 300ms;
	}
	.booknow-btn{
		color: #fff;
		width: 100%;
		height: 2.875rem;
		background: #222;
		border: 0px;
	}
	.contact-btn:hover{
		color: #fff;
		background: #222;
	}
	.contact-btn:hover path{
		stroke: #fff;
	}
	.detail-btn:hover{
		color: #fff;
		background: #222;
	}
	.detail-btn:hover path{
		stroke: #fff;
	}
	.ourMotobikeSwiper .swiper-slide{
		display: flex;
		border: 1px solid #262626;
		background: #fff;
	}
	.our-motobike-slide-left{
		width: 22.4375rem;
	}
	.our-motobike-slide-right{
		width: calc(100% - 22.4375rem);
		border-left: 1px solid #262626;
		display: flex;
		flex-direction: column;
	}
	.our-motobike-btn{
		display: flex;
		flex-wrap: wrap;
	}
	.ourMotobikeSwiper .swiper-button-next:after, .ourMotobikeSwiper .swiper-button-prev:after{
		display: none;
	}
	.ourMotobikeSwiper .swiper-button-next, .ourMotobikeSwiper .swiper-button-prev{
		width: 3rem;
		height: 3rem;
		border-radius: 50%;
		background: #fff;
		border: 1px solid #262626;
		display: flex;
		justify-content: center;
		align-items: center;
		top: auto;
		bottom: 0;
		transition: all 300ms;
	}
	.ourMotobikeSwiper .swiper-button-next{
		right: 45%;
	}
	.ourMotobikeSwiper .swiper-button-prev{
		left: 45%;
	}
	.ourMotobikeSwiper .swiper-button-next svg, .ourMotobikeSwiper .swiper-button-prev svg{
		width: 1.5rem;
	}
	.ourMotobikeSwiper .swiper-button-next path, .ourMotobikeSwiper .swiper-button-prev path{
		transition: all 300ms;
	}
	.ourMotobikeSwiper .swiper-button-next:hover, .ourMotobikeSwiper .swiper-button-prev:hover{
		background: #262626;
	}
	.ourMotobikeSwiper .swiper-button-next:hover svg path, .ourMotobikeSwiper .swiper-button-prev:hover svg path{
		stroke: #fff;
	}
	.our-motorbikes-title2{
		color: #1A1A1A;
		text-align: right;
		margin: 0 auto;
		margin-top: 2rem;
		width: 87.5rem;
	}
	.our-motobike-slide-right ul li span:nth-child(1) {
		color: #222;
		font-size: 0.875rem;
		font-style: normal;
		font-weight: 500;
		line-height: 120%;
		letter-spacing: 0.00875rem;
		flex-shrink: 0;
	}
	.our-motobike-slide-right ul li span:nth-child(2) {
		color: #6A6A6A;
		font-size: 0.875rem;
		font-style: normal;
		font-weight: 400;
		line-height: 120%;
		letter-spacing: 0.00875rem;
		margin-left: 0.25rem;
	}

	@media only screen and (max-width: 767px) {
		.ourMotobikeSwiper{
			width: 100%;
			padding-left: 4.27rem !important;
		}
		.ourMotobikeSwiper .swiper-slide {
			flex-direction: column;
		}
		.our-motobike-slide-title {
			flex-direction: column;
			border-right: 1px solid #262626;
			border-bottom:  none;
			width: 11.46667rem;
			height: 51.46667rem;
		}
		.our-motobike-slide-title h3{
			border-left: none;
			transform: rotate(270deg);
			transform-origin: center;
			font-size: 3.73333rem;
			font-style: normal;
			font-weight: 800;
			line-height: 120%; /* 4.48rem */
			letter-spacing: 0.03733rem;
			width: 30rem;
		}
		.our-motobike-slide-title img {
			width: 8.652rem;
			height: 7.47467rem;

		}
		.our-motobike-slide-title .item-image-our-motobike {
			display: flex;
			padding: 2.06027rem 2.07653rem 2.66507rem 1.47147rem;
			justify-content: center;
			align-items: center;
			border-bottom: 1px solid #1A1A1A ;
		}
		.our-motobike-slide-left {
			width: 100%;
			display: flex;
		}
		.our-motobike-slide-picture {
			width: 100%;
			height: 51.46667rem;
		}
		.our-motobike-slide-right{
			width: 100%;
			border-top: 1px solid #262626;
			border-left: none;
		}
		.our-motobike-slide-right ul{
			font-size: 3.2rem;
			font-style: normal;
			font-weight: 800;
			line-height: 120%; /* 3.84rem */
			letter-spacing: 0.016rem;
			padding: 3.2rem;
		}
		.our-motobike-slide-right ul li::before{
			width: 4.26667rem;
			height: 4.26667rem;
		}
		.contact-btn-mobile {
			font-size: 3.73333rem;
			font-style: normal;
			font-weight: 800;
			line-height: 120%;
			padding: 0 !important;
			display: flex;
			height: 11.73333rem;
			padding: 1.66667rem 3.33333rem;
			justify-content: center;
			align-items: center;
		}
		.contact-btn-mobile svg {
			width: 4.26667rem;
			margin-left: 2rem;
		}
		.booknow-btn{
			border: 1px solid var(--greyscaletext-80, #262626);
			background: var(--orange-orange-600, #E35C13);
			display: flex;
			width: 100%;
			height: 12.26667rem;
			padding: 2.66667rem 6.13333rem;
			justify-content: center;
			align-items: center;
			font-size: 3.73333rem;
			font-style: normal;
			font-weight: 800;
			line-height: 120%;
		}
		.ourMotobikeSwiper .swiper-button-prev,
		.ourMotobikeSwiper .swiper-button-next {
			display: none !important;
		}
		.our-motobike-slide-right ul li span:nth-child(1){
			font-size: 3.73333rem;
			letter-spacing: 0.03733rem;
		}
		.our-motobike-slide-right ul li span:nth-child(2){
			font-size: 3.73333rem;
			letter-spacing: 0.03733rem;
		}
		.our-motobike-slide-right ul li{
			padding-left: 7.36rem;
		}
		.ourMotobikeSwiper{
			margin-top: 5.33rem;
		}
		.contact-btn{
			order: 2;
		}
		.detail-btn{
			background: #F96515;
			color: #fff;
			order: 1;
		}
	}

	.lets-ride-with-us-slide{
		position: relative;
	}
	.let-ride-with-us{
		margin-bottom: 6.25rem;
	}
	.let-ride-with-us .section-title{
		text-align: center;
		color: #1A1A1A;
		text-transform: uppercase;
	}
	.let-ride-with-us-slide{
		margin-top: 2rem;
	}
	.letRideSwiper{
		width: 95.5rem;
		padding: 0 4rem !important;
		margin: 0 auto;
		margin-top: 1.5rem;
	}
	.tourList-slide-info .tour-info-detail-item span:nth-child(2) {
		color: #454545;
		font-weight: 400;
	}
	.tourList-slide-info .tour-info-detail-item span:nth-child(3) {
		color: #1D1D1D;
		font-weight: 700;
	}
	.let-ride-with-us-slide{
		position: relative;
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

	@media only screen and (max-width: 767px) {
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
	}
	#ourbike .banner{
		z-index: 0;
	}


</style>

<div id="ourbike" class="banner-trigger">
	<!-- banner -->
	<div class="banner-content">
		<h1>OUR BIKES</h1>
		<p class="description">
			Honda's motorcycle lineup encompasses a wide range of options, from sleek and nimble scooters to powerful and stylish sport bikes. Explore the open road with confidence on a Honda motorcycle.
		</p>
	</div>
	<div class="overlay-banner"></div>
	<img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/bg_page_contact.jpg" alt="banner" class="banner">

	<!-- slide bike -->

</div>
<section id="slide-bikes">
	<div class="title">
		<span><a href="/">Vietnam Motorbike Tour Expert &nbsp; /</a></span>
		<span>&nbsp; Our bikes</span>
	</div>
	<div class="our-other-models">
		<div class="swiper ourMotobikeSwiper">
			<div class="swiper-wrapper">
				<div class="swiper-slide swiper-slide-mobile">
					<div class="our-motobike-slide-left">
						<div class="our-motobike-slide-title">
							<div class="item-image-our-motobike">
								<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/ourmtblogo.svg">
							</div>
							<h3>HONDA CRF 300L</h3>
						</div>
						<div class="our-motobike-slide-picture">
							<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-22.png">
							<img class="our-motobike-slide-picture-hover" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/omtkimg.jpg">
						</div>
					</div>
					<div class="our-motobike-slide-right">
						<ul>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
						</ul>
						<div class="our-motobike-btn">
							<button class="contact-btn btn-global contact-btn-mobile">
								<a href="">
									Contact now
									<svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
										<path d="M7.08497 2.83815C6.88249 2.33193 6.39221 2 5.84701 2H4.01316C3.31554 2 2.75 2.5654 2.75 3.26302C2.75 9.19281 7.55719 14 13.487 14C14.1846 14 14.75 13.4344 14.75 12.7368L14.7503 10.9026C14.7503 10.3574 14.4185 9.86724 13.9122 9.66475L12.1546 8.96196C11.6999 8.78007 11.1822 8.86193 10.806 9.17546L10.3523 9.55378C9.82258 9.99526 9.04309 9.96015 8.55546 9.47252L7.27815 8.19404C6.79052 7.70641 6.75449 6.92756 7.19596 6.39779L7.57422 5.9442C7.88774 5.56797 7.97033 5.05011 7.78844 4.59539L7.08497 2.83815Z" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</a>
							</button>
							<button class="detail-btn btn-global contact-btn-mobile">
								<a href="/">
									Details
									<svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
										<path d="M4.08334 8H13.4167M13.4167 8L9.41667 4M13.4167 8L9.41667 12" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</a>
							</button>
						</div>
					</div>
				</div>
				<div class="swiper-slide swiper-slide-mobile">
					<div class="our-motobike-slide-left">
						<div class="our-motobike-slide-title">
							<div class="item-image-our-motobike">
								<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/ourmtblogo.svg">
							</div>
							<h3>HONDA CRF 300L</h3>
						</div>
						<div class="our-motobike-slide-picture">
							<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-22.png">
							<img class="our-motobike-slide-picture-hover" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/omtkimg.jpg">
						</div>
					</div>
					<div class="our-motobike-slide-right">
						<ul>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
						</ul>
						<div class="our-motobike-btn">
							<button class="contact-btn btn-global contact-btn-mobile">
								<a href="">
									Contact now
									<svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
										<path d="M7.08497 2.83815C6.88249 2.33193 6.39221 2 5.84701 2H4.01316C3.31554 2 2.75 2.5654 2.75 3.26302C2.75 9.19281 7.55719 14 13.487 14C14.1846 14 14.75 13.4344 14.75 12.7368L14.7503 10.9026C14.7503 10.3574 14.4185 9.86724 13.9122 9.66475L12.1546 8.96196C11.6999 8.78007 11.1822 8.86193 10.806 9.17546L10.3523 9.55378C9.82258 9.99526 9.04309 9.96015 8.55546 9.47252L7.27815 8.19404C6.79052 7.70641 6.75449 6.92756 7.19596 6.39779L7.57422 5.9442C7.88774 5.56797 7.97033 5.05011 7.78844 4.59539L7.08497 2.83815Z" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</a>
							</button>
							<button class="detail-btn btn-global contact-btn-mobile">
								<a href="/">
									Details
									<svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
										<path d="M4.08334 8H13.4167M13.4167 8L9.41667 4M13.4167 8L9.41667 12" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</a>
							</button>
						</div>
					</div>
				</div>
				<div class="swiper-slide swiper-slide-mobile">
					<div class="our-motobike-slide-left">
						<div class="our-motobike-slide-title">
							<div class="item-image-our-motobike">
								<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/ourmtblogo.svg">
							</div>
							<h3>HONDA CRF 300L</h3>
						</div>
						<div class="our-motobike-slide-picture">
							<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-22.png">
							<img class="our-motobike-slide-picture-hover" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/omtkimg.jpg">
						</div>
					</div>
					<div class="our-motobike-slide-right">
						<ul>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
						</ul>
						<div class="our-motobike-btn">
							<button class="contact-btn btn-global contact-btn-mobile">
								<a href="">
									Contact now
									<svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
										<path d="M7.08497 2.83815C6.88249 2.33193 6.39221 2 5.84701 2H4.01316C3.31554 2 2.75 2.5654 2.75 3.26302C2.75 9.19281 7.55719 14 13.487 14C14.1846 14 14.75 13.4344 14.75 12.7368L14.7503 10.9026C14.7503 10.3574 14.4185 9.86724 13.9122 9.66475L12.1546 8.96196C11.6999 8.78007 11.1822 8.86193 10.806 9.17546L10.3523 9.55378C9.82258 9.99526 9.04309 9.96015 8.55546 9.47252L7.27815 8.19404C6.79052 7.70641 6.75449 6.92756 7.19596 6.39779L7.57422 5.9442C7.88774 5.56797 7.97033 5.05011 7.78844 4.59539L7.08497 2.83815Z" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</a>
							</button>
							<button class="detail-btn btn-global contact-btn-mobile">
								<a href="">
									Details
									<svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
										<path d="M4.08334 8H13.4167M13.4167 8L9.41667 4M13.4167 8L9.41667 12" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</a>
							</button>
						</div>
					</div>
				</div>
				<div class="swiper-slide swiper-slide-mobile">
					<div class="our-motobike-slide-left">
						<div class="our-motobike-slide-title">
							<div class="item-image-our-motobike">
								<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/ourmtblogo.svg">
							</div>
							<h3>HONDA CRF 300L</h3>
						</div>
						<div class="our-motobike-slide-picture">
							<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/omtkimg.jpg">
							<img class="our-motobike-slide-picture-hover" src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-22.png">
						</div>
					</div>
					<div class="our-motobike-slide-right">
						<ul>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
							<li>
								<span>Engine Type: </span>
								<span>liquid-cooled single-cylinder four-stroke</span>
							</li>
						</ul>
						<div class="our-motobike-btn">
							<button class="contact-btn btn-global contact-btn-mobile">
								<a href="">
									Contact now
									<svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
										<path d="M7.08497 2.83815C6.88249 2.33193 6.39221 2 5.84701 2H4.01316C3.31554 2 2.75 2.5654 2.75 3.26302C2.75 9.19281 7.55719 14 13.487 14C14.1846 14 14.75 13.4344 14.75 12.7368L14.7503 10.9026C14.7503 10.3574 14.4185 9.86724 13.9122 9.66475L12.1546 8.96196C11.6999 8.78007 11.1822 8.86193 10.806 9.17546L10.3523 9.55378C9.82258 9.99526 9.04309 9.96015 8.55546 9.47252L7.27815 8.19404C6.79052 7.70641 6.75449 6.92756 7.19596 6.39779L7.57422 5.9442C7.88774 5.56797 7.97033 5.05011 7.78844 4.59539L7.08497 2.83815Z" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</a>
							</button>
							<button class="detail-btn btn-global contact-btn-mobile">
								<a href="">
									Details
									<svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
										<path d="M4.08334 8H13.4167M13.4167 8L9.41667 4M13.4167 8L9.41667 12" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</a>
							</button>
						</div>
					</div>
				</div>
			</div>
			<div class="swiper-button-next">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</div>
			<div class="swiper-button-prev">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</div>
		</div>
	</div>
</section>

<section id="compare-bike">
	<div class="infomation-top">
		<div class="title">
			<h2>COMPARE</h2>
			<span>MOTOR SPECIFICATIONS</span>
		</div>

		<div class="list-bike">
			<div class="bike-item">
				<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-22.png" alt="bike">
				<span class="name">HondaXR150L</span>
				<div class="close-btn">
					<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
						<path d="M12.25 12.25L7.00002 7.00002M7.00002 7.00002L1.75 1.75M7.00002 7.00002L12.25 1.75M7.00002 7.00002L1.75 12.25" stroke="#F1F1F1" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<div class="edit-btn">
					<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
						<path d="M2.33203 11.6671H11.6654M2.33203 11.6671V9.33373L6.9987 4.66706M2.33203 11.6671L4.66536 11.667L9.33203 7.00039M6.9987 4.66706L8.67206 2.99368L8.67307 2.99269C8.90342 2.76234 9.0188 2.64696 9.1518 2.60375C9.26896 2.56568 9.39517 2.56568 9.51233 2.60375C9.64524 2.64693 9.76048 2.76218 9.9905 2.9922L11.0054 4.00708C11.2364 4.23809 11.352 4.35365 11.3952 4.48684C11.4333 4.604 11.4333 4.7302 11.3952 4.84736C11.352 4.98045 11.2366 5.09584 11.0059 5.32652L11.0054 5.32701L9.33203 7.00039M6.9987 4.66706L9.33203 7.00039" stroke="#262626" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>

				<div class="add_item_box">
					<div class="add_icon">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
							<path d="M6 12H12M12 12H18M12 12V18M12 12V6" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<span>OPTION 1</span>
				</div>
			</div>

			<div class="bike-item">
				<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-22.png" alt="bike">
				<span class="name">HondaXR150L</span>
				<div class="close-btn">
					<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
						<path d="M12.25 12.25L7.00002 7.00002M7.00002 7.00002L1.75 1.75M7.00002 7.00002L12.25 1.75M7.00002 7.00002L1.75 12.25" stroke="#F1F1F1" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<div class="edit-btn">
					<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
						<path d="M2.33203 11.6671H11.6654M2.33203 11.6671V9.33373L6.9987 4.66706M2.33203 11.6671L4.66536 11.667L9.33203 7.00039M6.9987 4.66706L8.67206 2.99368L8.67307 2.99269C8.90342 2.76234 9.0188 2.64696 9.1518 2.60375C9.26896 2.56568 9.39517 2.56568 9.51233 2.60375C9.64524 2.64693 9.76048 2.76218 9.9905 2.9922L11.0054 4.00708C11.2364 4.23809 11.352 4.35365 11.3952 4.48684C11.4333 4.604 11.4333 4.7302 11.3952 4.84736C11.352 4.98045 11.2366 5.09584 11.0059 5.32652L11.0054 5.32701L9.33203 7.00039M6.9987 4.66706L9.33203 7.00039" stroke="#262626" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>

				<div class="add_item_box">
					<div class="add_icon">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
							<path d="M6 12H12M12 12H18M12 12V18M12 12V6" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<span>OPTION 1</span>
				</div>
			</div>

			<div class="bike-item">
				<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-22.png" alt="bike">
				<span class="name">HondaXR150L</span>
				<div class="close-btn">
					<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
						<path d="M12.25 12.25L7.00002 7.00002M7.00002 7.00002L1.75 1.75M7.00002 7.00002L12.25 1.75M7.00002 7.00002L1.75 12.25" stroke="#F1F1F1" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<div class="edit-btn">
					<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
						<path d="M2.33203 11.6671H11.6654M2.33203 11.6671V9.33373L6.9987 4.66706M2.33203 11.6671L4.66536 11.667L9.33203 7.00039M6.9987 4.66706L8.67206 2.99368L8.67307 2.99269C8.90342 2.76234 9.0188 2.64696 9.1518 2.60375C9.26896 2.56568 9.39517 2.56568 9.51233 2.60375C9.64524 2.64693 9.76048 2.76218 9.9905 2.9922L11.0054 4.00708C11.2364 4.23809 11.352 4.35365 11.3952 4.48684C11.4333 4.604 11.4333 4.7302 11.3952 4.84736C11.352 4.98045 11.2366 5.09584 11.0059 5.32652L11.0054 5.32701L9.33203 7.00039M6.9987 4.66706L9.33203 7.00039" stroke="#262626" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>

				<div class="add_item_box">
					<div class="add_icon">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
							<path d="M6 12H12M12 12H18M12 12V18M12 12V6" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<span>OPTION 1</span>
				</div>
			</div>
		</div>

	</div>
	<div class="popup-bike">
		<div>
			<div class="bike-item-popup">
				<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-22.png" alt="bike">
				<div class="name">HondaXR150L</div>
				<div class="switch_item_box">
					<div class="switch_icon">
						<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
							<path d="M9.30986 2.65273C8.9634 2.66299 8.63451 2.80756 8.39269 3.05588L3.06104 8.39257C2.93686 8.5166 2.83834 8.66389 2.77113 8.82602C2.70391 8.98815 2.66931 9.16194 2.66931 9.33745C2.66931 9.51296 2.70391 9.68675 2.77113 9.84888C2.83834 10.011 2.93686 10.1583 3.06104 10.2823L8.39269 15.614C8.51364 15.7507 8.66133 15.8612 8.82666 15.9386C8.99199 16.0161 9.17143 16.0588 9.35391 16.0641C9.53639 16.0695 9.71802 16.0373 9.8876 15.9697C10.0572 15.9021 10.2111 15.8005 10.3398 15.671C10.4686 15.5416 10.5694 15.3871 10.6361 15.2172C10.7028 15.0473 10.734 14.8655 10.7276 14.683C10.7213 14.5006 10.6777 14.3214 10.5994 14.1564C10.5211 13.9915 10.4098 13.8444 10.2724 13.7242L7.21852 10.6653H28.0009C28.3551 10.6653 28.6947 10.5246 28.9452 10.2742C29.1956 10.0237 29.3363 9.68407 29.3363 9.32989C29.3363 8.97571 29.1956 8.63604 28.9452 8.3856C28.6947 8.13516 28.3551 7.99446 28.0009 7.99446H7.23364L10.2724 4.94564C10.465 4.75855 10.5967 4.51776 10.6503 4.25468C10.704 3.9916 10.6771 3.71845 10.5732 3.47088C10.4693 3.22332 10.2931 3.01282 10.0678 2.86687C9.8424 2.72092 9.57828 2.64629 9.30986 2.65273ZM22.6541 15.9869C22.3902 15.9896 22.133 16.0705 21.915 16.2193C21.697 16.3681 21.528 16.5782 21.4293 16.823C21.3306 17.0678 21.3067 17.3364 21.3606 17.5948C21.4144 17.8531 21.5436 18.0898 21.7319 18.2748L24.7908 21.3337H4.0034C3.64922 21.3337 3.30955 21.4744 3.05911 21.7248C2.80867 21.9753 2.66797 22.3149 2.66797 22.6691C2.66797 23.0233 2.80867 23.363 3.05911 23.6134C3.30955 23.8638 3.64922 24.0045 4.0034 24.0045H24.7858L21.7319 27.0634C21.588 27.1818 21.4705 27.3289 21.3869 27.4954C21.3032 27.6618 21.2554 27.844 21.2463 28.03C21.2373 28.2161 21.2673 28.402 21.3343 28.5758C21.4014 28.7496 21.5041 28.9074 21.6359 29.0392C21.7676 29.1709 21.9254 29.2736 22.0992 29.3407C22.273 29.4078 22.4589 29.4378 22.645 29.4287C22.8311 29.4197 23.0132 29.3718 23.1797 29.2882C23.3461 29.2045 23.4933 29.087 23.6116 28.9431L28.9432 23.6064C29.191 23.3564 29.33 23.0186 29.33 22.6666C29.33 22.3146 29.191 21.9768 28.9432 21.7267L23.6116 16.39C23.487 16.2623 23.3381 16.1608 23.1737 16.0915C23.0092 16.0223 22.8325 15.9867 22.6541 15.9869Z" fill="white"/>
						</svg>
					</div>
				</div>
			</div>
			<div class="bike-item-popup">
				<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-22.png" alt="bike">
				<div class="name">HondaXR150L</div>
				<div class="switch_item_box">
					<div class="switch_icon">
						<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
							<path d="M9.30986 2.65273C8.9634 2.66299 8.63451 2.80756 8.39269 3.05588L3.06104 8.39257C2.93686 8.5166 2.83834 8.66389 2.77113 8.82602C2.70391 8.98815 2.66931 9.16194 2.66931 9.33745C2.66931 9.51296 2.70391 9.68675 2.77113 9.84888C2.83834 10.011 2.93686 10.1583 3.06104 10.2823L8.39269 15.614C8.51364 15.7507 8.66133 15.8612 8.82666 15.9386C8.99199 16.0161 9.17143 16.0588 9.35391 16.0641C9.53639 16.0695 9.71802 16.0373 9.8876 15.9697C10.0572 15.9021 10.2111 15.8005 10.3398 15.671C10.4686 15.5416 10.5694 15.3871 10.6361 15.2172C10.7028 15.0473 10.734 14.8655 10.7276 14.683C10.7213 14.5006 10.6777 14.3214 10.5994 14.1564C10.5211 13.9915 10.4098 13.8444 10.2724 13.7242L7.21852 10.6653H28.0009C28.3551 10.6653 28.6947 10.5246 28.9452 10.2742C29.1956 10.0237 29.3363 9.68407 29.3363 9.32989C29.3363 8.97571 29.1956 8.63604 28.9452 8.3856C28.6947 8.13516 28.3551 7.99446 28.0009 7.99446H7.23364L10.2724 4.94564C10.465 4.75855 10.5967 4.51776 10.6503 4.25468C10.704 3.9916 10.6771 3.71845 10.5732 3.47088C10.4693 3.22332 10.2931 3.01282 10.0678 2.86687C9.8424 2.72092 9.57828 2.64629 9.30986 2.65273ZM22.6541 15.9869C22.3902 15.9896 22.133 16.0705 21.915 16.2193C21.697 16.3681 21.528 16.5782 21.4293 16.823C21.3306 17.0678 21.3067 17.3364 21.3606 17.5948C21.4144 17.8531 21.5436 18.0898 21.7319 18.2748L24.7908 21.3337H4.0034C3.64922 21.3337 3.30955 21.4744 3.05911 21.7248C2.80867 21.9753 2.66797 22.3149 2.66797 22.6691C2.66797 23.0233 2.80867 23.363 3.05911 23.6134C3.30955 23.8638 3.64922 24.0045 4.0034 24.0045H24.7858L21.7319 27.0634C21.588 27.1818 21.4705 27.3289 21.3869 27.4954C21.3032 27.6618 21.2554 27.844 21.2463 28.03C21.2373 28.2161 21.2673 28.402 21.3343 28.5758C21.4014 28.7496 21.5041 28.9074 21.6359 29.0392C21.7676 29.1709 21.9254 29.2736 22.0992 29.3407C22.273 29.4078 22.4589 29.4378 22.645 29.4287C22.8311 29.4197 23.0132 29.3718 23.1797 29.2882C23.3461 29.2045 23.4933 29.087 23.6116 28.9431L28.9432 23.6064C29.191 23.3564 29.33 23.0186 29.33 22.6666C29.33 22.3146 29.191 21.9768 28.9432 21.7267L23.6116 16.39C23.487 16.2623 23.3381 16.1608 23.1737 16.0915C23.0092 16.0223 22.8325 15.9867 22.6541 15.9869Z" fill="white"/>
						</svg>
					</div>
				</div>
			</div>
			<div class="bike-item-popup">
				<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/image-22.png" alt="bike">
				<div class="name">HondaXR150L</div>
				<div class="switch_item_box">
					<div class="switch_icon">
						<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
							<path d="M9.30986 2.65273C8.9634 2.66299 8.63451 2.80756 8.39269 3.05588L3.06104 8.39257C2.93686 8.5166 2.83834 8.66389 2.77113 8.82602C2.70391 8.98815 2.66931 9.16194 2.66931 9.33745C2.66931 9.51296 2.70391 9.68675 2.77113 9.84888C2.83834 10.011 2.93686 10.1583 3.06104 10.2823L8.39269 15.614C8.51364 15.7507 8.66133 15.8612 8.82666 15.9386C8.99199 16.0161 9.17143 16.0588 9.35391 16.0641C9.53639 16.0695 9.71802 16.0373 9.8876 15.9697C10.0572 15.9021 10.2111 15.8005 10.3398 15.671C10.4686 15.5416 10.5694 15.3871 10.6361 15.2172C10.7028 15.0473 10.734 14.8655 10.7276 14.683C10.7213 14.5006 10.6777 14.3214 10.5994 14.1564C10.5211 13.9915 10.4098 13.8444 10.2724 13.7242L7.21852 10.6653H28.0009C28.3551 10.6653 28.6947 10.5246 28.9452 10.2742C29.1956 10.0237 29.3363 9.68407 29.3363 9.32989C29.3363 8.97571 29.1956 8.63604 28.9452 8.3856C28.6947 8.13516 28.3551 7.99446 28.0009 7.99446H7.23364L10.2724 4.94564C10.465 4.75855 10.5967 4.51776 10.6503 4.25468C10.704 3.9916 10.6771 3.71845 10.5732 3.47088C10.4693 3.22332 10.2931 3.01282 10.0678 2.86687C9.8424 2.72092 9.57828 2.64629 9.30986 2.65273ZM22.6541 15.9869C22.3902 15.9896 22.133 16.0705 21.915 16.2193C21.697 16.3681 21.528 16.5782 21.4293 16.823C21.3306 17.0678 21.3067 17.3364 21.3606 17.5948C21.4144 17.8531 21.5436 18.0898 21.7319 18.2748L24.7908 21.3337H4.0034C3.64922 21.3337 3.30955 21.4744 3.05911 21.7248C2.80867 21.9753 2.66797 22.3149 2.66797 22.6691C2.66797 23.0233 2.80867 23.363 3.05911 23.6134C3.30955 23.8638 3.64922 24.0045 4.0034 24.0045H24.7858L21.7319 27.0634C21.588 27.1818 21.4705 27.3289 21.3869 27.4954C21.3032 27.6618 21.2554 27.844 21.2463 28.03C21.2373 28.2161 21.2673 28.402 21.3343 28.5758C21.4014 28.7496 21.5041 28.9074 21.6359 29.0392C21.7676 29.1709 21.9254 29.2736 22.0992 29.3407C22.273 29.4078 22.4589 29.4378 22.645 29.4287C22.8311 29.4197 23.0132 29.3718 23.1797 29.2882C23.3461 29.2045 23.4933 29.087 23.6116 28.9431L28.9432 23.6064C29.191 23.3564 29.33 23.0186 29.33 22.6666C29.33 22.3146 29.191 21.9768 28.9432 21.7267L23.6116 16.39C23.487 16.2623 23.3381 16.1608 23.1737 16.0915C23.0092 16.0223 22.8325 15.9867 22.6541 15.9869Z" fill="white"/>
						</svg>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="infomation-compare-bottom">
		<div class="compare-index">
			<span>1. Kerb weight</span>
			<div>
				<span>199kg / 439lbs</span>
				<span>169kg / 432lbs</span>
				<span>179kg / 437lbs</span>
			</div>
		</div>
		<div class="compare-index">
			<span>2. Kerb weight</span>
			<div>
				<span>199kg / 439lbs</span>
				<span>169kg / 432lbs</span>
				<span>179kg / 437lbs</span>
			</div>
		</div>
		<div class="compare-index">
			<span>3. Kerb weight</span>
			<div>
				<span>199kg / 439lbs</span>
				<span>169kg / 432lbs</span>
				<span>179kg / 437lbs</span>
			</div>
		</div>
		<div class="compare-index">
			<span>4. Kerb weight</span>
			<div>
				<span>199kg / 439lbs</span>
				<span>169kg / 432lbs</span>
				<span>179kg / 437lbs</span>    
			</div>
		</div>
		<div class="compare-index">
			<span>5. Kerb weight</span>
			<div>
				<span>199kg / 439lbs</span>
				<span>169kg / 432lbs</span>
				<span>179kg / 437lbs</span>
			</div>
		</div>
	</div>
</section>

<div class="let-ride-with-us">
	<h2 class="section-title box-container"> LET’S RIDE WITH US </h2>
	<div class="let-ride-with-us-slide">
		<div class="swiper letRideSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
			<div class="swiper-wrapper">
				<?php foreach (get_list_popular_tour() as $tour) : ?>
				<div class="swiper-slide all-tours-item">
					<div class="tourList-slide-info">
						<div class="tourList-slide-info-img">
							<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/Frame-12.png" alt="">
						</div>
						<div class="tour-item-price"> From <span> <?= min_price_tour($tour) ?> USD/Day </span> </div>
						<h3 class="tour-item-title"> <a href="/" target="_blank"> <?= $tour->post_title ?> </a> </h3>
						<div class="tour-info-list">
							<div class="tour-info-detail-item">
								<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-1.svg">
								<span> Duration: </span>
								<span> <?= $tour->number_day ?> days / <?= $tour->number_day - 1 ?> nights </span>
							</div>
							<div class="tour-info-detail-item">
								<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Component-147.svg">

								<span> Destinations: </span>
								<span>

									<?=
	get_short_destination($tour)
									?>
								</span>
							</div>
							<div class="tour-info-detail-item">
								<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/ROAD.svg">
								<span> Tour Level: </span>
								<span> <?= get_tour_level($tour) ?> </span>
							</div>
						</div>

					</div>
					<div class="tour-item-btn">
						<button class="book-tour-btn-g btn-global">
							<a href="/" target="_blank">
								Book now
							</a>
						</button>
						<button class="details-btn btn-global">
							<a href="/" target="_blank">
								Details
							</a>
						</button>

						<div>
							<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
								<path d="M3.63845 12.5565C5.19545 14.1044 7.91084 16.2499 11.0002 16.2499C14.0895 16.2499 16.8043 14.1044 18.3614 12.5565C18.772 12.1482 18.978 11.9434 19.1088 11.5426C19.202 11.2566 19.202 10.7434 19.1088 10.4574C18.978 10.0566 18.772 9.85174 18.3613 9.44347C16.8043 7.89557 14.0895 5.75 11.0002 5.75C7.91084 5.75 5.19545 7.89557 3.63845 9.44347C3.2275 9.85202 3.022 10.0564 2.8912 10.4574C2.79791 10.7434 2.79791 11.2566 2.8912 11.5426C3.022 11.9436 3.22749 12.1479 3.63845 12.5565Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
								<path d="M9.25 11C9.25 11.9665 10.0335 12.75 11 12.75C11.9665 12.75 12.75 11.9665 12.75 11C12.75 10.0335 11.9665 9.25 11 9.25C10.0335 9.25 9.25 10.0335 9.25 11Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
							</svg>
						</div>
					</div>


				</div>
				<?php endforeach; ?>
			</div>
			<div class="swiper-button-next btn-swiper-global" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-14bc9acf53d4a9110" aria-disabled="false">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
			</div>
			<div class="swiper-button-prev btn-swiper-global swiper-button-disabled" tabindex="-1" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-14bc9acf53d4a9110" aria-disabled="true">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
			</div>
			<div class="swiper-pagination"></div>
			<span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
		<div class="slide-item-hover">
			<?php foreach (get_list_popular_tour() as $tour) : ?>
			<div class="tourList-slide-info-img-hover">
				<img data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt="" class="info-img-hover-bg"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt="" class="info-img-hover-bg" /></noscript>
				<div class="info-img-hover-header">
					<p class="info-img-hover-header-title">
						<?= $tour->post_title  ?> </p>
					<div class="info-img-hover-header-price">
						<span>From</span>
						<span><?= min_price_tour($tour) ?> USD/Day</span>
					</div>
				</div>
				<div class="info-img-hover-sub">
					<div class="info-img-hover-sub-item">
						<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/Group-12.svg" alt="">
						<span>Duration:</span>
						<span> <?= $tour->number_day ?> Days / <?= $tour->number_day - 1 ?> Nights </span>
					</div>
					<div class="info-img-hover-sub-item">
						<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/ROAD-1.svg" alt="">
						<span>Tour level:</span>
						<span>&gt; <?= get_tour_level($tour) ?></span>
					</div>
				</div>
				<div class="info-img-hover-main">
					<div class="info-img-hover-main-highlight">
						<div>HIGHLIGHT</div>
						<?= get_tour_highlight($tour) ?>
					</div>
					<div class="info-img-hover-main-destination">
						<div>DESTINATIONS:</div>
						<ol>
							<?php foreach ($tour->tour_details as $dt) : ?>
							<li> <?= $dt['end_location'] ?? '' ?> </li>
							<?php endforeach; ?>
						</ol>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>






<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Initialize Swiper -->
<script>
	var swiperBikes = new Swiper(".swiper-slide-bike", {
		slidesPerView: 2,
		navigation: {
			nextEl: ".btn-next-bike",
			prevEl: ".btn-prev-bike",
		},
	});

	let swiperRideWithUs = new Swiper(".tourListRide", {
		slidesPerView: 4,
	});

	var ourMotobikeSwiper = new Swiper(".ourMotobikeSwiper", {
		navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		},
		breakpoints: {
			0: {
				spaceBetween: 16,
				slidesPerView: 1.15,
			},
			768: {
				spaceBetween: 24,
				slidesPerView: 2,
			},
		}
	})

	var allTourPopularTourSwiper = new Swiper('.letRideSwiper', {
		navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		},
		breakpoints: {
			240: {
				slidesPerView: 1.2,
				spaceBetween: 16,
				pagination: {
					el: ".swiper-pagination",
					type: "progressbar",
				},
			},
			768: {
				slidesPerView: 4,
				spaceBetween: 24,
			}
		}
	})

	const tourItemBtn = document.querySelectorAll('.tour-item-btn>div')
	const tourItemHover = document.querySelectorAll('.tourList-slide-info-img-hover')
	const popularTourSlide = document.querySelectorAll('.all-tours-item')

	function myViewFunction(x) {
		if (x.matches) { // If media query matches
			let viewed = []
			tourItemBtn.forEach((item, index) => {
				viewed[index] = false
				item.addEventListener('click', () => {
					if(!viewed[index]){
						tourItemHover[index].style.visibility = 'visible'
						tourItemHover[index].style.opacity = '1'
						viewed[index] = true
					}
					else{
						tourItemHover[index].style.visibility = 'hidden'
						tourItemHover[index].style.opacity = '0'
						viewed[index] = false
					}
				})
			})
		} else {
			tourItemBtn.forEach((item, index) => {
				item.addEventListener('mouseenter', () => {
					tourItemHover[index].style.visibility = 'visible'
					tourItemHover[index].style.opacity = '1'
					popularTourSlide[index].style.zIndex = '2'
				})
				item.addEventListener('mouseleave', () => {
					tourItemHover[index].style.visibility = 'hidden'
					tourItemHover[index].style.opacity = '0'
					popularTourSlide[index].style.zIndex = '1'
				})
			})
		}
	}

	// Create a MediaQueryList object
	var x = window.matchMedia("(max-width: 767px)")

	// Call listener function at run time
	myViewFunction(x);

	// Attach listener function on state changes
	x.addEventListener("change", function() {
		myViewFunction(x);
	}); 


	//    handle open popup bike

	const add_icon = document.querySelectorAll(".bike-item > .add_item_box > .add_icon")
	const close_icon = document.querySelectorAll("#compare-bike .list-bike > .bike-item .close-btn")
	const edit_icon = document.querySelectorAll(".list-bike > .bike-item .edit-btn")
	const popUpBikes = document.querySelector("#compare-bike .popup-bike")
	const add_item_box = document.querySelectorAll(".bike-item > .add_item_box")
	const divPopUpBike = document.querySelector("#compare-bike .popup-bike > div")  
	const switch_item_box = document.querySelectorAll(".bike-item-popup .switch_item_box")
	const compareIndexElements = document.querySelectorAll("#compare-bike .infomation-compare-bottom .compare-index > div");
	const compareIndexDetails = [];
	compareIndexElements.forEach(element => {
		const compareIndexDetail = element.querySelectorAll("span");
		compareIndexDetails.push(compareIndexDetail);
	});

	const openPopUpBike = (index) => {
		popUpBikes.style.opacity = '1'
		popUpBikes.style.visibility = 'visible'


		// xử lý khi click vào nút thay đổi xe thì đóng popup
		switch_item_box.forEach((item,index1) => {
			item.addEventListener("click",()=>{
				closePopUpBike()
				add_item_box[index].style.opacity = '0'
				add_item_box[index].style.visibility = 'hidden'
				compareIndexDetails.forEach((indexDetail) => {
					indexDetail[index].style.opacity ='1'
				}) 
			})

		})

	}

	const closePopUpBike = () => {
		popUpBikes.style.opacity = '0'
		popUpBikes.style.visibility = 'hidden'
	}
	// xử lý khi click vào nút + thì hiển thị add item
	add_icon.forEach((item,index) => {
		item.addEventListener("click",() => {
			openPopUpBike(index)
		})
	})
	// xử lý khi click vào nút edit thì hiển thị popup
	edit_icon.forEach((item,index) => {
		item.addEventListener("click",() => {
			openPopUpBike(index)
		})
	})

	// xử lý khi click vào nút x thì hiển thị add item
	close_icon.forEach((item,index) => {
		item.addEventListener("click" , () => {
			console.log(index);
			add_item_box[index].style.opacity = '1'
			add_item_box[index].style.visibility = 'visible'
			compareIndexDetails.forEach((item) => {
				item[index].style.opacity = '0';
			}) 
		})
	})


	window.addEventListener("click" , (e) => {
		if(e.target === popUpBikes){
			closePopUpBike()
		}
	})


</script>

<?php
get_footer();
?>