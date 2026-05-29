<?php
/*
Template Name: Custom Homepage
*/
get_header();
$year = intval(date("Y"));
$code = isset($_GET['variable_name']) ? $_GET['variable_name'] : 1;
// $isMob = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "mobile"));
?>
<style>
    .hidden-h1 {
        transform: translateY(-500%);
        position: absolute;
        top: 0;
        left: 0
    }

    @media screen and (min-width:768px) {
        .ti-widget[data-layout-id="4"][data-set-id=light-background] .ti-review-content {
            height: 240px !important
        }
    }

    .ti-widget[data-layout-id="4"][data-set-id=light-background] .ti-reviews-container-wrapper {
        margin: 0
    }

    .ti-reviews-container .ti-next:after,
    .ti-reviews-container .ti-prev:after {
        width: 1.5rem !important;
        height: 1.5rem !important;
        transform: rotate(0) !important;
        background-repeat: no-repeat;
        background-size: contain !important;
        background-position: center center;
        top: .65rem !important
    }

    .ti-reviews-container .ti-next:after {
        background: url(/wp-content/uploads/2024/05/Arrow_Right_LG.svg) !important;
        right: .75rem !important
    }

    .ti-reviews-container .ti-prev:after {
        background: url(/wp-content/uploads/2024/05/Arrow_Left_LG.svg) !important;
        left: .75rem !important
    }

    .ti-reviews-container .ti-next:before,
    .ti-reviews-container .ti-prev:before {
        display: none !important
    }

    .ti-reviews-container .ti-next:hover,
    .ti-reviews-container .ti-prev:hover {
        background: #f96515 !important;
        border-color: #f96515
    }

    .faq.box-container .faq-container .faq-item .content-faq p {
        text-align: justify;
        margin-bottom: 10px
    }

    .tourToJoinSwiper {
        display: flex;
        justify-content: center;
        align-items: center
    }

    .tourToJoinSwiper .swiper-wrapper>p {
        width: 100%;
        text-align: center
    }

    .btn-global.sold-out {
        background: #e35c13 !important;
        color: #fff !important
    }

    .available-join-time-item,
    .banner-search-tour-input-choose li {
        cursor: pointer
    }

    .tourToJoinSwiper {
        min-height: 32.5rem
    }

    @media screen and (max-width:767px) {
        .tourToJoinSwiper .swiper-wrapper>p {
            font-size: 3.73333rem
        }

        .tourToJoinSwiper {
            min-height: 125rem
        }
    }

    .destination-bar {
        margin: 0 .25rem
    }

    .tourList .tour-item-btn>button a svg {
        width: 1rem;
        height: 1rem;
        display: none
    }

    .tour-item-btn>button:nth-child(2):hover a svg {
        display: block
    }

    .homepage-banner {
        position: relative;
        background: #000
    }

    .homepageBannerSwiper {
        height: 100vh
    }

    .about-mte-vid iframe,
    .homepageBannerSwiper video,
    .tour-info-thumbs>div>img {
        width: 100%;
        height: 100%;
        object-fit: cover
    }

    .homepageBannerSwiper .swiper-button-next:a.best-vietname-mb>.best-contentfter {
        display: none
    }

    .homepageBannerSwiper .swiper-button-prev:after,
    .ppTours .swiper-button-next:after,
    .ppTours .swiper-button-prev:after {
        display: none
    }

    .homepageBannerSwiper .swiper.best-vietname-mb p-button-prev {
        width: 3rem;
        height: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fff;
        border-top-right-radius: 50%;
        border-bottom-right-radius: 50%;
        left: 0
    }

    .about-button-secondary path,
    .amazingDestinationSwiper .swiper-button-next path,
    .amazingDestinationSwiper .swiper-button-prev path,
    .detail-btn path,
    .homepageBannerSwiper .swiper-button-next:hover,
    .homepageBannerSwiper .swiper-button-next:hover svg path,
    .homepageBannerSwiper .swiper-button-prev,
    .homepageBannerSwiper .swiper-button-prev svg path,
    .ppTours .swiper-button-next path,
    .ppTours .swiper-button-prev path,
    .tour-item-btn>div svg path,
    .tourGuideSwiper .swiper-button-next path,
    .tourGuideSwiper .swiper-button-prev path,
    .tourListSwiper .swiper-button-next path,
    .tourListSwiper .swiper-button-prev path,
    .tourToJoinSwiper .swiper-button-next path,
    .tourToJoinSwiper .swiper-button-prev path {
        transition: all 300ms
    }

    .homepageBannerSwiper .swiper-button-next:hover,
    .homepageBannerSwiper .swiper-button-prev:hover {
        background: #262626
    }

    .amazingDestinationSwiper .swiper-button-next:hover svg path,
    .amazingDestinationSwiper .swiper-button-prev:hover svg path,
    .contact-btn:hover path,
    .detail-btn:hover path,
    .homepageBannerSwiper .swiper-button-next:hover svg path,
    .homepageBannerSwiper .swiper-button-prev:hover svg path,
    .maybeYdkSwiper .swiper-button-next:hover svg path,
    .maybeYdkSwiper .swiper-button-prev:hover svg path,
    .ourMotobikeSwiper .swiper-button-next:hover svg path,
    .ourMotobikeSwiper .swiper-button-prev:hover svg path,
    .ppTours .swiper-button-next:hover svg path,
    .ppTours .swiper-button-prev:hover svg path,
    .tourGuideSwiper .swiper-button-next:hover svg path,
    .tourGuideSwiper .swiper-button-prev:hover svg path,
    .tourListSwiper .swiper-button-next:hover svg path,
    .tourListSwiper .swiper-button-prev:hover svg path,
    .tourToJoinSwiper .swiper-button-next:hover svg path,
    .tourToJoinSwiper .swiper-button-prev:hover svg path {
        stroke: #fff
    }

    .homepageBannerSwiper .swiper-button-next,
    .homepageBannerSwiper .swiper-button-prev {
        width: 3rem;
        height: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(0, 0, 0, .4);
        border-top-left-radius: 50%;
        border-bottom-left-radius: 50%
    }

    .homepageBannerSwiper .swiper-button-next {
        right: 0
    }

    .homepageBannerSwiper .swiper-button-prev {
        left: 0;
        transform: scaleX(-1)
    }

    .homepageBannerSwiper .swiper-button-next svg,
    .homepageBannerSwiper .swiper-button-prev svg {
        width: 1.5rem;
        height: auto
    }

    .homepageBannerSwiper .swiper-button-prev svg {
        transform: scaleX(-1)
    }

    .banner-search-tour-input {
        padding: 1rem;
        border: 1px solid #fff;
        background: rgba(0, 0, 0, .65);
        backdrop-filter: blur(2.5px);
        width: 19.09375rem;
        height: 5.3125rem;
        position: relative;
        transition: all 300ms
    }

    .banner-search-tour-input:nth-child(1) {
        z-index: 5
    }

    .banner-search-tour-input:nth-child(2) {
        z-index: 4
    }

    .banner-search-tour-input:nth-child(3) {
        z-index: 3
    }

    .banner-search-tour-input:nth-child(4) {
        z-index: 2
    }

    .banner-search-tour-input:hover {
        background: #fff
    }

    .banner-search-tour-input-title {
        display: flex;
        align-items: center
    }

    .banner-search-tour-input-title img {
        width: auto;
        height: 1.25rem
    }

    .banner-search-tour-input-title>img.img-hover,
    .banner-search-tour-input:hover .banner-search-tour-input-title>img:nth-child(1) {
        display: none
    }

    .banner-search-tour-input-title span {
        color: #f1f1f1;
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: .00875rem;
        margin-left: .5rem;
        transition: all 300ms
    }

    .banner-search-tour-input:hover .banner-search-tour-input-title span {
        color: rgba(38, 38, 38, .6)
    }

    .banner-search-tour-input:hover .banner-search-tour-input-title>img.img-hover {
        display: block
    }

    .banner-search-tour-input-label {
        cursor: pointer;
        color: #fff;
        font-family: "Trip Sans";
        letter-spacing: .00875rem;
        margin-top: .75rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 300ms
    }

    .banner-search-tour-input:hover .banner-search-tour-input-label {
        color: #262626
    }

    .banner-button-search-tour,
    .banner-search-tour-input-choose div,
    .banner-search-tour-input-label {
        font-size: .875rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%
    }

    .banner-button-search-tour {
        width: 11.3125rem;
        height: 5.3125rem;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #262626;
        text-align: center;
        font-family: "Trip Sans";
        background: #fff;
        border: 0;
        cursor: pointer;
        transition: all 300ms
    }

    .banner-button-search-tour:hover {
        background: #e35c13;
        color: #fff
    }

    .banner-search-tour {
        position: absolute;
        bottom: 1.94rem;
        z-index: 2;
        display: flex;
        left: 50%;
        transform: translateX(-50%)
    }

    .banner-search-tour-input-choose {
        position: absolute;
        left: 0;
        width: 100%;
        z-index: 10;
        visibility: hidden;
        opacity: 0;
        padding: .5rem;
        background: #fff;
        transition: all 300ms;
        box-shadow: 0 0 10px rgba(0, 0, 0, .3);
        max-height: 20rem;
        overflow: auto;
        font-size: .875rem
    }

    .banner-search-tour-input-choose div {
        color: #000;
        font-family: Trip Sans;
        letter-spacing: .00875rem;
        list-style-type: none
    }

    .topheader .swiper-wrapper {
        transition-timing-function: ease;
        color: #fff;
        padding: 0;
        margin: 0
    }

    .top-banner {
        position: absolute;
        top: 5rem;
        width: 100%;
        z-index: 3
    }

    .topheader .swiper-slide {
        color: rgba(255, 255, 255, .53);
        font-family: "Trip Sans";
        font-size: 3rem;
        font-style: normal;
        font-weight: 900;
        line-height: 120%;
        letter-spacing: .09rem
    }

    .why-we-are {
        padding: 6.25rem 0
    }

    .why-we-are-title {
        color: #1a1a1a;
        text-align: center
    }

    .why-we-are-list {
        display: flex;
        justify-content: space-between;
        margin-top: 2.5rem
    }

    @media screen and (max-width:767px) {
        .banner-search-tour-input-choose {
            max-height: 47rem
        }

        .why-we-are-list {
            margin-top: 8.53rem !important
        }

        .why-we-are-item:nth-child(n+3) {
            padding-top: 6.4rem !important
        }
    }

    .why-we-are-item {
        width: 10.6875rem;
        display: flex;
        flex-direction: column;
        align-items: center
    }

    .why-we-are-item-title {
        color: #262626;
        text-align: center;
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: .00875rem
    }

    .why-we-are-item-img {
        width: auto;
        height: 3.55381rem;
        margin-top: 1rem
    }

    .why-we-are-item-line {
        height: .1875rem;
        width: .6875rem;
        background: #222;
        margin-top: 1rem
    }

    .why-we-are button,
    .why-we-are-item-description {
        text-align: center;
        font-family: "Trip Sans";
        font-style: normal;
        line-height: 120%
    }

    .why-we-are-item-description {
        color: #262626;
        font-size: .75rem;
        font-weight: 400;
        letter-spacing: .00375rem;
        margin-top: 1rem
    }

    .why-we-are button {
        display: flex;
        width: 8.6875rem;
        height: 2.75rem;
        padding: .625rem 1.25rem;
        justify-content: center;
        align-items: center;
        background: #f96515;
        border: 0;
        color: #fff;
        font-size: .875rem;
        font-weight: 700;
        margin: 0 auto;
        margin-top: 2rem;
        text-transform: uppercase
    }

    .about-mte {
        padding-top: 3.75rem;
        padding-bottom: 35.75rem;
        background: url(/wp-content/uploads/2024/01/IMG_5295-5.png);
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;
        position: relative
    }

    .about-mte-overlay {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        z-index: 0;
        background: linear-gradient(180deg, rgba(0, 0, 0, .8) 52.84%, rgba(255, 89, 0, .8) 75.09%)
    }

    .about-mte-expert>div:nth-child(1) {
        display: flex;
        justify-content: space-between;
        position: relative
    }

    .about-mte-left {
        width: 50rem
    }

    .about-mte-heading {
        display: flex;
        justify-content: space-between
    }

    .about-mte-title {
        width: 29.125rem;
        color: #fff
    }

    .about-mte-btn {
        display: flex
    }

    .about-button-primary,
    .about-button-secondary {
        display: flex;
        width: 10.125rem;
        height: 3.0625rem;
        justify-content: center;
        align-items: center
    }

    .about-button-primary {
        color: #262626;
        background: #fff;
        border: 0;
        padding: 1rem 2rem
    }

    .about-button-secondary {
        color: #fff;
        background: 0 0;
        border: 1px solid #fff;
        transition: all 300ms
    }

    .about-button-secondary svg {
        width: 1rem;
        height: auto;
        margin-left: .5rem
    }

    .about-button-secondary:hover {
        color: #262626;
        background: #fff;
        border-left: 1px solid #222
    }

    .about-button-secondary:hover svg path {
        stroke: #262626
    }

    .about-mte-vid {
        width: 49.6875rem;
        height: 27.90331rem;
        background: #fff;
        padding: .05rem;
        margin-top: .69rem
    }

    .about-mte-right {
        width: 30.92744rem
    }

    .about-mte-description:hover,
    .about-mte-right img {
        width: 100%
    }

    .about-mte-description {
        position: relative;
        margin-top: -6.5rem;
        width: 46.0625rem;
        overflow: hidden;
        background: linear-gradient(90deg, rgba(0, 0, 0, .7) 2.54%, transparent 43.65%);
        backdrop-filter: blur(4.5px);
        transition: all 300ms
    }

    .about-mte-description-wrapper {
        padding: 1rem;
        width: 87.5rem;
        display: flex;
        flex-wrap: nowrap;
        justify-content: space-between;
        border: 1px solid rgba(242, 242, 242, .4);
        transition: all 300ms
    }

    .about-mte-description-item {
        width: 28rem;
        flex-shrink: 0;
        display: flex;
        align-items: center
    }

    .about-mte-description-item p {
        color: #f1f1f1;
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: .00219rem
    }

    .about-mte-description-item:not(:first-child) p {
        background: linear-gradient(90deg, #f1f1f1 0, rgba(241, 241, 241, 0) 57.14%);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent
    }

    .about-mte-description-item svg {
        width: 2rem;
        height: auto;
        flex-shrink: 0;
        margin-left: .69rem
    }

    .about-mte-description:hover .about-mte-description-wrapper {
        background: #1a1a1a
    }

    @media screen and (min-width:768px) {
        .our-motobike-btn .contact-btn {
            border-right: 1px solid #262626
        }

        .tripadvisor-container {
            margin-top: 1.75rem
        }

        .about-mte-description:hover .about-mte-description-item:not(:first-child) p {
            color: #f1f1f1;
            background: 0 0;
            -webkit-text-fill-color: #f1f1f1;
            -webkit-background-clip: text
        }
    }

    .aboutTextInfinite {
        margin-top: 5.5rem
    }

    .aboutTextInfinite .swiper-wrapper {
        transition-timing-function: linear;
        padding: 0;
        margin: 0
    }

    .aboutTextInfinite .swiper-slide {
        color: #fff;
        font-family: "Trip Sans";
        font-size: 6rem;
        font-style: normal;
        font-weight: 900;
        line-height: 100%;
        letter-spacing: .18rem
    }

    .most-popular-tour {
        margin-top: -38rem
    }

    .ppTours {
        margin-top: 1.19rem
    }

    .popularTours {
        padding-bottom: 2rem
    }

    .popularTours .swiper-slide,
    .tour-info-thumbs {
        display: flex
    }

    .popularTours .main-picture {
        width: 54.875rem;
        height: 35.1875rem;
        flex-shrink: 0;
        position: relative
    }

    .popularTours .main-picture img {
        position: absolute;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 1;
        transition: all 300ms
    }

    .popularTours .tour-info {
        width: calc(100% - 54.875rem);
        background: #1d1d1d;
        backdrop-filter: blur(2px);
        padding: 1.5rem;
        z-index: 10
    }

    .tour-info-thumbs>div {
        position: relative;
        width: 8.625rem;
        height: 6.82813rem;
        padding: 1.05rem .25rem
    }

    .tour-info-thumbs>div::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url(/wp-content/uploads/2023/11/film.svg);
        background-size: 100%;
        background-repeat: no-repeat;
        opacity: .11;
        transition: all 300ms
    }

    .tour-info-thumbs>div.active::before,
    .tour-info-thumbs>div:hover::before {
        opacity: 1
    }

    .tour-info-thumbs>div:not(:first-child) {
        margin-left: 1.88rem
    }

    .amazing-destination-btn {
        position: absolute;
        right: 1.37rem;
        bottom: 1.62rem;
        opacity: 0;
        transition: all 300ms
    }

    .amazing-destination-btn svg {
        width: 1.5rem;
        height: auto
    }

    .tour-info-title {
        width: 100%;
        color: #fff;
        font-family: "Trip Sans";
        font-size: 1.25rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        margin-top: .98rem
    }

    .customize-your-tour button:hover span,
    .tour-info-title a,
    .tour-item-btn>button:hover a {
        color: #fff
    }

    .tour-info-detail,
    .tour-info-price,
    .tour-info-title {
        padding-bottom: .75rem;
        border-bottom: 1px solid rgba(255, 255, 255, .4)
    }

    .tour-info-price {
        color: #fff;
        text-align: center;
        font-family: "Trip Sans";
        font-size: 1.25rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        display: flex;
        align-items: center;
        margin-top: .81rem
    }

    .tour-info-detail {
        margin-top: .75rem
    }

    .tour-info-price span {
        font-size: 2rem;
        letter-spacing: .005rem;
        margin-left: .75rem
    }

    .tour-info-detail>.tour-info-detail-item:not(:first-child) {
        margin-top: .63rem
    }

    .tour-info-detail>.tour-info-detail-item:nth-child(3) {
        position: relative
    }

    .tour-info-detail-item {
        display: flex;
        align-items: center;
        width: fit-content
    }

    .tour-info-detail-item>img {
        width: auto;
        height: 1rem;
        margin-right: .25rem
    }

    .tour-info-detail-item>span {
        color: #f1f1f1;
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        font-weight: 400;
        line-height: 120%;
        letter-spacing: .00875rem;
        display: flex;
        white-space: nowrap
    }

    .tour-info-detail-item>span.title-item-list {
        font-weight: 700;
        margin-left: .25rem;
        display: flex !important
    }

    .tour-destination-popup ol li,
    .tour-info-description p {
        font-size: .875rem;
        line-height: 150%;
        letter-spacing: .00219rem
    }

    .tour-info-description p {
        color: #f1f1f1;
        margin-top: .81rem
    }

    .tour-info-btn {
        margin-top: 1.56rem;
        display: flex
    }

    .tour-btn-primary,
    .tour-info-detail-item button {
        justify-content: center;
        align-items: center;
        border: 0;
        background: #fff
    }

    .tour-btn-primary {
        width: 15.1875rem;
        height: 2.75rem;
        flex-shrink: 0;
        transition: all 300ms
    }

    .tour-btn-secondary,
    .tour-item-btn>div {
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 300ms
    }

    .tour-btn-secondary {
        width: 7.375rem;
        height: 2.75rem;
        border: 1px solid #fff;
        background: 0 0;
        color: #fff
    }

    .tour-btn-primary:hover,
    .tour-btn-secondary:hover {
        background: #e35c13;
        color: #fff
    }

    .tour-btn-secondary svg {
        width: 1rem;
        height: auto;
        flex-shrink: 0;
        margin-left: .5rem
    }

    .tour-btn-secondary:hover {
        border: 0
    }

    .tour-info-detail-item button {
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        display: inline-flex;
        margin-left: .5rem;
        position: relative;
        padding: 0;
        z-index: 1
    }

    .tour-destination-popup {
        background: rgba(255, 255, 255, .9);
        backdrop-filter: blur(5px);
        padding: 1rem;
        position: absolute;
        visibility: hidden;
        opacity: 0;
        right: 1rem;
        bottom: 1rem;
        transition: all 300ms;
        z-index: 10;
        width: fit-content
    }

    .tour-destination-popup h3,
    .tour-item-price span {
        color: #262626;
        font-family: "Trip Sans";
        font-size: 1.25rem;
        font-style: normal;
        font-weight: 700;
        line-height: 100%
    }

    .tour-item-price span {
        color: #f96515;
        line-height: 120%;
        margin-left: .25rem
    }

    .tour-destination-popup img {
        width: 100%;
        height: .1875rem
    }

    .tour-destination-popup ol {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        list-style-type: none
    }

    .tour-destination-popup ol li {
        color: #262626;
        margin-bottom: .5rem
    }

    .tour-info-detail-item button:hover+.tour-destination-popup {
        opacity: 1;
        visibility: visible
    }

    .tour-item-price {
        color: #6a6a6a;
        font-size: 1rem;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: .0125rem;
        padding-bottom: .75rem;
        border-bottom: 1px solid #c5c5c5;
        display: flex;
        align-items: center;
        width: 18.75rem;
        margin: 0 auto;
        margin-top: 1rem
    }

    .tour-item-btn {
        width: 100%;
        display: flex;
        height: 3rem;
        background: #fff;
        border-top: 1px solid #c5c5c5
    }

    .tour-item-btn>button {
        width: 17.75rem;
        border: 0;
        background: #fff;
        transition: all 300ms
    }

    .tour-item-btn>button:hover {
        background: #e35c13
    }

    .tour-item-btn>button a {
        color: #1d1d1d
    }

    .tour-item-btn>div {
        flex-grow: 1;
        border-left: 1px solid #c5c5c5;
        cursor: pointer
    }

    .tour-item-btn>div svg {
        width: 1.3125rem;
        height: auto
    }

    .tour-info-detail-item button svg {
        width: 1.5rem;
        height: auto
    }

    .ppTours .swiper-button-next,
    .ppTours .swiper-button-prev {
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        backdrop-filter: blur(2px);
        display: flex;
        justify-content: center;
        align-items: center;
        transition: all 300ms
    }

    .ppTours .swiper-button-next {
        right: -1.5rem
    }

    .ppTours .swiper-button-prev {
        left: -1.5rem
    }

    .amazingDestinationSwiper .swiper-button-next svg,
    .amazingDestinationSwiper .swiper-button-prev svg,
    .maybeYdkSwiper .swiper-button-next svg,
    .maybeYdkSwiper .swiper-button-prev svg,
    .ourMotobikeSwiper .swiper-button-next svg,
    .ourMotobikeSwiper .swiper-button-prev svg,
    .ppTours .swiper-button-next svg,
    .ppTours .swiper-button-prev svg,
    .tourGuideSwiper .swiper-button-next svg,
    .tourGuideSwiper .swiper-button-prev svg,
    .tourListSwiper .swiper-button-next svg,
    .tourListSwiper .swiper-button-prev svg,
    .tourToJoinSwiper .swiper-button-next svg,
    .tourToJoinSwiper .swiper-button-prev svg {
        width: 1.5rem
    }

    .popularTours .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active,
    .ppTours .swiper-button-next:hover,
    .ppTours .swiper-button-prev:hover {
        background: #f96515
    }

    .ppTours,
    .tour-item-btn {
        position: relative
    }

    .popularTours .swiper-pagination {
        bottom: 0
    }

    .popularTours .swiper-pagination .swiper-pagination-bullet {
        width: 4.90278rem;
        height: .25rem;
        background: #cbcbcb;
        border-radius: 0;
        opacity: 1
    }

    .ppTour-tripad-logo {
        position: absolute;
        width: 8.5rem;
        z-index: 2;
        right: 28.5rem;
        top: -4rem
    }

    .tourList-title-mb {
        display: none
    }

    .tourList {
        margin-top: 6.25rem
    }

    .tourList-category {
        width: 95.5rem;
        padding-left: 4rem;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        position: relative
    }

    .tourList .tourList-category:nth-child(3) .tourList-swiper-info,
    .tourList .tourList-category:nth-child(4) .tourList-swiper-info {
        left: calc(50% + 15rem)
    }

    .tourList-category-left {
        width: 17.1875rem
    }

    .tourList-category-title {
        color: #1a1a1a
    }

    .tourList-category-left-container {
        margin-top: 2rem;
        display: flex;
        justify-content: space-between
    }

    .tourList-category-short-description {
        width: 15.375rem
    }

    .tourList-category-short-description>div {
        padding: .75rem;
        border: 1px solid rgba(197, 197, 197, .4)
    }

    .tourList-category-short-description>div p {
        color: #454545;
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        font-weight: 400;
        line-height: 120%;
        letter-spacing: .00875rem;
        margin-bottom: 1rem
    }

    .tourList-category-short-description>div>div {
        padding-top: 1.5rem;
        border-top: 1px solid rgba(197, 197, 197, .4);
        display: flex;
        align-items: center;
        justify-content: space-between
    }

    .tourList-category-short-description>div>div span:last-child {
        align-self: self-end
    }

    .tourList-category-short-description>div>div:nth-child(2) {
        margin-bottom: 1rem
    }

    .tourList-category-short-description a {
        border: 1px solid #f96515;
        background: #f96515;
        width: 100%;
        height: 2.75rem;
        color: #fff
    }

    .tourListSwiper {
        width: 72.5rem
    }

    .tourListSwiper .swiper-wrapper {
        position: unset
    }

    .tourList-slide-info-img {
        width: 100%;
        height: 14.9375rem;
        overflow: hidden
    }

    .tourList-slide-info-img>img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1);
        transition: all 300ms
    }

    .tourList-swiper-info {
        width: 46.125rem;
        height: fit-content;
        position: absolute;
        bottom: 0;
        left: calc(50% + 7rem);
        transform: translateX(-50%);
        z-index: 0
    }

    .amazingDestinationSwiper .swiper-button-next::after,
    .amazingDestinationSwiper .swiper-button-prev::after,
    .tourList-slide-info-img-hover-mb,
    .tourListSwiper .swiper-button-next::after,
    .tourListSwiper .swiper-button-prev::after {
        display: none
    }

    .tourList-slide-info-img-hover {
        position: absolute;
        width: fit-content;
        height: fit-content;
        bottom: 3rem;
        left: 0;
        padding: 2rem;
        opacity: 0;
        transition: all 300ms;
        display: flex;
        flex-direction: column;
        color: #fff
    }

    .tourList-slide-info-img-hover::after {
        content: "";
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
        z-index: -1;
        background: rgba(0, 0, 0, .7)
    }

    .tourList-slide-info-img-hover .info-img-hover-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -2
    }

    .tourList-slide-info-img-hover .info-img-hover-header {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem
    }

    .info-img-hover-header .info-img-hover-header-title {
        width: 50%;
        color: #f1f1f1;
        font-family: Trip Sans;
        font-size: 1.25rem;
        font-weight: 800;
        line-height: 120%
    }

    .info-img-hover-header .info-img-hover-header-price {
        width: 50%;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: center
    }

    .info-img-hover-header .info-img-hover-header-price span:nth-child(1) {
        color: #f1f1f1;
        text-align: right;
        font-family: Trip Sans;
        font-size: 1rem;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: .0125rem
    }

    .info-img-hover-header .info-img-hover-header-price span:nth-child(2) {
        color: #f96515;
        text-shadow: 0 0 45px #f96515;
        font-family: Trip Sans;
        font-size: 1.25rem;
        font-weight: 800;
        line-height: 120%
    }

    .tourList-slide-info-img-hover .info-img-hover-header+img {
        width: 100%;
        height: 1px;
        margin-bottom: 1rem;
        object-fit: cover
    }

    .tourList-slide-info-img-hover .info-img-hover-sub {
        display: flex;
        align-items: center;
        margin-bottom: 2.5rem
    }

    .info-img-hover-sub .info-img-hover-sub-item {
        display: flex;
        align-items: center;
        margin-right: 2.5rem;
        color: #f1f1f1;
        font-family: Trip Sans;
        font-size: .875rem;
        font-weight: 400;
        line-height: 120%;
        letter-spacing: .00875rem
    }

    .info-img-hover-sub .info-img-hover-sub-item img {
        width: 1rem;
        height: 1rem
    }

    .info-img-hover-sub .info-img-hover-sub-item span:nth-child(2) {
        margin: 0 .25rem
    }

    .info-img-hover-sub .info-img-hover-sub-item span:nth-child(3) {
        font-weight: 800
    }

    .info-img-hover-main {
        display: flex
    }

    .info-img-hover-main .info-img-hover-main-highlight {
        padding-right: 1.5rem;
        max-width: 26rem
    }

    @media screen and (max-width:767px) {
        .info-img-hover-main .info-img-hover-main-highlight>p {
            font-size: 3.73333rem
        }

        .tourList .tour-item-btn>button a span {
            display: none
        }
    }

    .info-img-hover-main .info-img-hover-main-destination ol {
        width: fit-content;
        display: grid;
        padding-left: 1rem;
        grid-template-columns: repeat(auto-fit, minmax(0, max-content));
        grid-auto-flow: column
    }

    .info-img-hover-main .info-img-hover-main-destination ol li {
        margin-right: 2rem;
        min-width: 7rem
    }

    .info-img-hover-main .info-img-hover-main-destination ol::before {
        content: "";
        grid-column: 1;
        width: 0;
        grid-row: 1/9
    }

    .info-img-hover-main .info-img-hover-main-destination,
    .info-img-hover-main .info-img-hover-main-highlight {
        width: fit-content;
        display: flex;
        flex-direction: column
    }

    .info-img-hover-main .info-img-hover-main-destination div,
    .info-img-hover-main .info-img-hover-main-highlight div {
        color: #f1f1f1;
        font-family: Trip Sans;
        font-size: .75rem;
        font-weight: 800;
        line-height: 120%;
        letter-spacing: .00375rem;
        margin-bottom: .75rem;
        border-bottom: 1px solid #c5c5c5;
        padding-bottom: .75rem
    }

    .info-img-hover-main .info-img-hover-main-destination img,
    .info-img-hover-main .info-img-hover-main-highlight img {
        width: 100%;
        height: 3px;
        margin-bottom: .75rem;
        object-fit: cover
    }

    .info-img-hover-main .info-img-hover-main-destination ol li,
    .info-img-hover-main .info-img-hover-main-highlight span {
        color: #f1f1f1;
        font-family: Trip Sans;
        font-size: .875rem;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: .00219rem;
        margin-bottom: .25rem
    }

    .tourList-slide-info .tour-item-title {
        color: #262626;
        margin-top: .75rem;
        min-height: 3rem;
        padding: 0 1rem
    }

    .tourList-slide-info .tour-item-title a {
        color: inherit;
    }

    .tourListSwiper .swiper-slide>button {
        width: 100%;
        height: 2.75rem;
        color: #fff;
        background: #222;
        border: 0
    }

    .tourListSwiper .swiper-slide .tour-info-detail-item>span,
    .tourToJoinSwiper .swiper-slide .tour-info-detail-item>span {
        color: #1d1d1d
    }

    .tourListSwiper .swiper-slide .tour-info-detail-item>span:first-child {
        display: flex;
        flex-shrink: 0
    }

    .tourList-category-short-description-item img {
        width: 1.75rem;
        margin-right: .75rem
    }

    .tourList-category-left-container .arrow-down {
        width: auto;
        height: 21.3125rem
    }

    .tour-info-list>.tour-info-detail-item:not(:first-child) {
        margin-top: .5rem
    }

    .tour-info-list {
        padding: .75rem 0 1.12rem;
        width: 18.75rem;
        margin: 0 auto;
        margin-top: .75rem;
        border-top: 1px solid #c5c5c5
    }

    .tourList-slide-info {
        position: relative
    }

    .tourListSwiper .swiper-button-next,
    .tourListSwiper .swiper-button-prev {
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        background: #fff;
        border: 1px solid #262626;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: all 300ms
    }

    .tourListSwiper {
        margin: 0;
        padding: 0 4rem
    }

    .tourListSwiper:after,
    .tourListSwiper:before {
        content: "";
        background: #fff;
        width: 4rem;
        height: 100%;
        position: absolute;
        top: 0;
        z-index: 2
    }

    .tourListSwiper:before {
        left: 0
    }

    .tourListSwiper .swiper-button-next,
    .tourListSwiper:after {
        right: 0
    }

    .tourListSwiper .swiper-button-prev {
        left: 0
    }

    .tourListSwiper .swiper-button-next:hover,
    .tourListSwiper .swiper-button-prev:hover {
        background: #262626
    }

    .tourList-category-short-description .percent,
    .tourList-category-short-description .year,
    .tourList-category-short-description-item span {
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        line-height: 120%;
        letter-spacing: .00875rem;
        color: #262626;
        font-weight: 700
    }

    .tourList-category-short-description-item span {
        color: #454545;
        font-weight: 400
    }

    .tourList>.tourList-category:not(:first-child) {
        margin-top: 5rem
    }

    .customize-your-tour {
        padding: 3.4rem 0;
        background: url(/wp-content/uploads/2024/05/footerBg-1.webp);
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;
        position: relative;
        margin-top: 11.31rem
    }

    .customize-your-tour-overlay {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background: linear-gradient(270deg, rgba(0, 0, 0, .8) 35.92%, rgba(0, 0, 0, .43) 89%)
    }

    .customize-your-tour-text {
        position: relative
    }

    .customize-your-tour-text img {
        width: auto;
        height: .5rem;
        margin-top: .56rem;
        margin-bottom: .56rem
    }

    .customize-your-tour-text>span {
        width: 19.4375rem;
        color: #fff
    }

    .customize-your-tour-text p {
        width: 21.3125rem;
        color: #fff;
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: .00219rem
    }

    .customize-your-tour .box-container {
        display: flex;
        justify-content: end;
        align-items: center;
        position: relative;
        z-index: 2
    }

    .customize-your-tour button {
        width: 14.4375rem;
        height: 14.4375rem;
        background: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 0;
        margin-left: 2.06rem;
        padding: 0 2.88rem;
        transition: all 300ms
    }

    .amazing-destinations-input ul,
    .customize-your-tour button span {
        font-family: "Trip Sans";
        font-style: normal;
        font-weight: 700;
        line-height: 120%
    }

    .customize-your-tour button span {
        color: #262626;
        text-align: center;
        font-size: 1.25rem;
        text-decoration: none
    }

    .customize-your-tour button:hover {
        background: #e35c13
    }

    .customize-your-tour-img-absolute {
        position: absolute;
        left: 0;
        bottom: 0;
        width: 50rem;
        z-index: 3
    }

    .amazing-destinations {
        margin-top: 6.25rem;
        margin-bottom: 6.25rem
    }

    .amazing-destinations-title,
    .available-join>span {
        color: #1a1a1a;
        text-align: center
    }

    .amazing-destinations-select {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 2.5rem !important
    }

    .amazing-destinations-input ul {
        width: 100%;
        padding: 1rem;
        color: #1d1d1d;
        font-size: 1.4rem;
        letter-spacing: .00875rem;
        background: #fff;
        border: 1px solid #1a1a1a;
        list-style-type: none;
        position: absolute;
        top: 100%;
        right: 0;
        opacity: 0;
        z-index: -3;
        cursor: pointer
    }

    .amazing-destinations-input-title {
        color: #262626;
        font-family: "Trip Sans";
        font-size: 1.5rem;
        font-style: normal;
        font-weight: 700;
        line-height: 110%;
        letter-spacing: .015rem
    }

    .amazing-destinations-input-selected span {
        color: #f96515;
        font-family: "Trip Sans";
        font-size: 2rem;
        font-style: normal;
        font-weight: 900;
        line-height: 100%;
        letter-spacing: .005rem;
        display: inline-block
    }

    .amazing-destinations-input {
        display: flex;
        align-items: center;
        position: relative
    }

    .amazing-destinations-input ul li:not(:first-child) {
        margin-top: .25rem
    }

    .amazing-destinations-input-selected {
        margin-left: 1rem;
        border: 2px solid #f96515;
        padding: .62rem 1rem;
        display: flex;
        align-items: center;
        width: 15.625rem;
        height: 3.25rem;
        justify-content: space-between;
        position: relative
    }

    .amazing-destinations-input-selected>div {
        position: absolute;
        right: 4rem;
        color: #f96515;
        font-size: 2rem;
        font-weight: 900;
        line-height: 100%;
        letter-spacing: .005rem;
        cursor: pointer;
        visibility: hidden;
        opacity: 0
    }

    .amazing-destinations-input-selected svg {
        width: 2rem;
        height: auto
    }

    .amazing-destinations-select>.amazing-destinations-input:not(:first-child) {
        margin-left: 1rem
    }

    .amazing-destinations-input-title.experience {
        margin-left: 1rem
    }

    .amazingDestinationSwiper {
        height: 35.625rem;
        display: flex;
        align-items: center
    }

    .amazingDestinationSwiper>p {
        width: 100%;
        text-align: center
    }

    .amazing-destination-item-picture>img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 1;
        transition: all 300ms
    }

    .amazing-destination-item-info-destination {
        display: flex;
        align-items: center;
        position: absolute;
        right: 0;
        bottom: 0;
        padding: .25rem .37rem;
        background: #fff
    }

    .amazing-destination-item-info-destination span {
        display: inline-block;
        color: #262626;
        font-family: "Trip Sans";
        font-size: .75rem;
        font-style: normal;
        font-weight: 800;
        line-height: 120%;
        letter-spacing: .00375rem;
        margin-left: .25rem
    }

    .amazing-destination-item-info {
        width: 91.36%;
        margin: 0 auto;
        padding-bottom: .5rem;
        border-bottom: 1px solid rgba(255, 255, 255, .4);
        position: relative
    }

    .amazing-destination-item-info-2 {
        display: flex;
        width: 91.36%;
        margin: 0 auto
    }

    .amazing-destination-item-info-2>div {
        display: flex;
        align-items: center
    }

    .amazing-destination-item-info-2>div>span {
        color: #f1f1f1;
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: .00875rem;
        margin-left: .5rem
    }

    .amazing-destination-item-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 0%;
        background: linear-gradient(180deg, transparent 0, rgba(0, 0, 0, .15) 36.12%, #000 100%);
        transition: all 300ms
    }

    .amazingDestinationSwiper {
        padding-bottom: 2rem;
        margin-top: 2rem
    }

    .amazingDestinationSwiper .swiper-pagination {
        bottom: 0
    }

    .amazingDestinationSwiper .swiper-pagination .swiper-pagination-bullet {
        width: 4.90278rem;
        height: .25rem;
        background: #cbcbcb;
        border-radius: 0;
        opacity: 1
    }

    .amazingDestinationSwiper .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active {
        background: #f96515
    }

    .amazingDestinationSwiper .swiper-slide {
        display: flex;
        align-items: end;
        padding-bottom: 1.72rem;
        overflow: hidden
    }

    .amazingDestinationSwiper .swiper-slide>div:nth-child(3) {
        position: relative;
        z-index: 2;
        width: 100%
    }

    .amazingDestinationSwiper .tour-info-thumbs {
        position: absolute;
        opacity: 0;
        top: 1rem;
        left: 1rem;
        transition: all 300ms
    }

    .amazingDestinationSwiper .swiper-slide:hover .tour-info-thumbs,
    .amazingDestinationSwiper .tour-info-thumbs>div.active::before,
    .amazingDestinationSwiper .tour-info-thumbs>div:hover:before,
    .tourGuideSwiper .swiper-slide:hover .tour-guide-picture .tour-guide-popup {
        opacity: 1
    }

    .amazingDestinationSwiper .swiper-slide:hover .amazing-destination-item-overlay {
        height: 50%
    }

    .amazingDestinationSwiper .swiper-slide:hover .amazing-destination-item-picture>img {
        transform: scale(1.07)
    }

    .amazingDestinationSwiper .swiper-slide:hover .amazing-destination-btn {
        opacity: 1;
        z-index: 2
    }

    .amazing-destination-item-info p {
        color: #fff;
        font-family: "Trip Sans";
        font-size: 1.25rem;
        font-style: normal;
        font-weight: 800;
        line-height: 120%
    }

    .amazing-destination-item-info p a {
        color: #fff
    }

    .amazing-destination-item-info-2 {
        margin-top: 1.25rem
    }

    .amazing-destination-item-info-2>div:not(:first-child) {
        margin-left: 2.25rem
    }

    .amazingDestinationSwiper .tour-info-thumbs>div {
        width: 7.1rem;
        height: 5.75rem
    }

    .amazingDestinationSwiper .tour-info-thumbs>div:not(:first-child) {
        margin-left: .88rem
    }

    .amazingDestinationSwiper .tour-info-thumbs>div::before {
        opacity: .4
    }

    .amazingDestinationSwiper .swiper-button-next,
    .amazingDestinationSwiper .swiper-button-prev {
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        background: #fff;
        border: 1px solid #262626;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: all 300ms
    }

    .amazingDestinationSwiper .swiper-button-next:hover,
    .amazingDestinationSwiper .swiper-button-prev:hover {
        background: #262626
    }

    .amazing-destinations>button {
        width: 8.6875rem;
        height: 2.75rem;
        border: 0;
        margin: 0 auto;
        margin-top: 1.75rem;
        background: #f96515;
        color: #fff
    }

    .tour-guide {
        margin-top: 6.25rem
    }

    .tour-guide-header {
        display: flex
    }

    .tour-guide-header .section-title {
        color: #1a1a1a;
        width: 21.25rem;
        flex-shrink: 0;
        font-size: 2.25rem
    }

    .tour-guide-header p:not(.section-title) {
        color: #3d3d3d;
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: .00219rem;
        flex-grow: 1;
        padding-right: 18.5rem;
        margin-left: 1rem
    }

    .tour-guide-header button {
        padding: .62rem 1.25rem;
        background: #f96515;
        color: #fff;
        border: 0;
        flex-shrink: 0;
        height: fit-content
    }

    .tourGuideSwiper {
        width: 95.5rem;
        padding: 0 4rem;
        margin: 0 auto;
        margin-top: 1.5rem
    }

    .tourGuideSwiper:after,
    .tourGuideSwiper:before {
        content: "";
        background: #fff;
        height: 100%;
        position: absolute;
        top: 0;
        z-index: 2
    }

    .tourGuideSwiper:before {
        width: 4rem;
        left: 0
    }

    .tourGuideSwiper:after {
        width: 3.9rem;
        right: 0
    }

    .tourGuideSwiper .swiper-slide {
        border: 1px solid #c5c5c5
    }

    .tour-guide-picture {
        width: 100%;
        height: 20.75rem;
        position: relative
    }

    .tour-guide-picture .tour-guide-popup {
        width: calc(100% - 1.5rem);
        height: calc(100% - 1.5rem);
        padding: .75rem;
        position: absolute;
        top: .75rem;
        left: .75rem;
        background: rgba(255, 255, 255, .9);
        backdrop-filter: blur(5px);
        opacity: 0;
        transition: all .3s;
        overflow: auto
    }

    .tour-guide-picture .tour-guide-popup::-webkit-scrollbar {
        width: 5px
    }

    .tour-guide-picture .tour-guide-popup::-webkit-scrollbar-track {
        background: #f1f1f1
    }

    .tour-guide-picture .tour-guide-popup::-webkit-scrollbar-thumb {
        background: #888
    }

    .tour-guide-picture .tour-guide-popup::-webkit-scrollbar-thumb:hover {
        background: #555
    }

    .tour-guide-picture .tour-guide-popup .tour-guide-popup-header {
        color: #262626;
        font-family: Trip Sans;
        font-size: .875rem;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: .00875rem;
        padding-bottom: .5rem;
        margin-bottom: .5rem;
        border-bottom: 1px solid #262626
    }

    .tour-guide-picture .tour-guide-popup p {
        color: #454545;
        font-family: Trip Sans;
        font-size: .875rem;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: .00219rem
    }

    .tour-guide-picture img {
        width: 100%;
        height: 100%;
        object-fit: cover
    }

    .tour-guide-name {
        color: #262626;
        font-family: "Trip Sans";
        font-size: 1.25rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        margin-top: 1.34rem;
        margin-bottom: 1.34rem;
        text-align: center
    }

    .maybe-ydk-item .maybeYdk-title a,
    .maybeYdkSwiper .swiper-slide .maybeYdk-title a,
    .tour-guide-name a {
        color: inherit;
        font-family: inherit;
        font-size: inherit;
        font-style: inherit;
        font-weight: inherit;
        line-height: inherit
    }

    .tour-guide-year-experience {
        padding: .88rem;
        border-top: 1px solid #c5c5c5;
        display: flex;
        flex-direction: column;
        align-items: center
    }

    .tour-guide-year-experience img {
        width: 2rem
    }

    .tour-guide-year-experience>span:nth-child(1) {
        color: #454545;
        font-family: "Trip Sans";
        font-size: 1rem;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: .0125rem;
        margin-top: .75rem
    }

    .tour-guide-year-experience>span:nth-child(2) {
        color: #262626;
        font-family: "Trip Sans";
        font-size: 1.25rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: .00313rem;
        margin-top: .25rem
    }

    .tourGuideSwiper .swiper-button-next,
    .tourGuideSwiper .swiper-button-prev {
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        background: #fff;
        border: 1px solid #262626;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: all 300ms
    }

    .tourGuideSwiper .swiper-button-next {
        right: 0
    }

    .tourGuideSwiper .swiper-button-prev {
        left: 0
    }

    .ourMotobikeSwiper .swiper-button-next:after,
    .ourMotobikeSwiper .swiper-button-prev:after,
    .tourGuideSwiper .swiper-button-next::after,
    .tourGuideSwiper .swiper-button-prev::after,
    .tourToJoinSwiper .swiper-button-next::after,
    .tourToJoinSwiper .swiper-button-prev::after {
        display: none
    }

    .tourGuideSwiper .swiper-button-next:hover,
    .tourGuideSwiper .swiper-button-prev:hover {
        background: #262626
    }

    .available-join {
        display: flex;
        flex-direction: column;
        margin-top: 6.25rem;
        position: relative
    }

    .available-join button a {
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center
    }

    .available-join .tourList-swiper-info {
        left: 50%;
        bottom: 4.5rem
    }

    .available-join>p {
        color: #3d3d3d;
        text-align: center;
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: .00219rem;
        margin-top: .75rem
    }

    .available-join-time-heading {
        display: flex;
        justify-content: space-between
    }

    .available-join-time-heading svg {
        width: 1.5rem;
        height: auto;
        margin-left: .5rem
    }

    .available-join-time-heading span {
        color: #6a6a6a;
        display: flex;
        align-items: center
    }

    .available-join-time-heading span.active {
        color: #f96515
    }

    .available-join-time-list {
        margin-top: 2rem
    }

    .available-join-time-list-wrapper {
        display: flex;
        justify-content: space-between
    }

    .available-join-time-item,
    .available-join-time-item-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        transition: all 300ms
    }

    .available-join-time-item {
        width: 5.5rem;
        height: 5.5rem;
        background: linear-gradient(180deg, rgb(126 126 126)0, rgba(122, 122, 122, 0) 50%)
    }

    .available-join-time-item-wrapper {
        flex-direction: column;
        width: 5.2rem;
        height: 5.2rem;
        background: #fff
    }

    .available-join-time-item.active,
    .available-join-time-item.active .available-join-time-item-wrapper,
    .available-join-time-item:hover,
    .available-join-time-item:hover .available-join-time-item-wrapper,
    .tourToJoinSwiper .swiper-button-next:hover,
    .tourToJoinSwiper .swiper-button-prev:hover {
        background: #262626
    }

    .available-join-time-item.active .available-join-time-item-wrapper>div:nth-child(1),
    .available-join-time-item:hover .available-join-time-item-wrapper>div:nth-child(1) {
        color: #fff
    }

    .available-join-time-item.active circle,
    .available-join-time-item:hover circle {
        fill: #fff
    }

    .available-join-time-item-wrapper>div:nth-child(1) {
        color: #a9a9a9;
        text-align: center;
        font-family: "Trip Sans";
        font-size: 1.125rem;
        font-style: normal;
        font-weight: 500;
        line-height: 110%;
        letter-spacing: .01125rem
    }

    .available-join-time-item-wrapper svg {
        width: .5rem;
        height: auto;
        margin-top: .25rem
    }

    .available-join-time-item-wrapper img {
        width: auto;
        height: 1rem;
        margin-top: .25rem
    }

    .tourToJoinSwiper {
        width: 95.5rem;
        margin: 0 auto;
        margin-top: 1.25rem;
        padding: 0 4rem;
        position: relative
    }

    .tourToJoinSwiper:after,
    .tourToJoinSwiper:before {
        content: "";
        background: #fff;
        width: 4rem;
        height: 100%;
        position: absolute;
        top: 0;
        z-index: 2
    }

    .tourToJoinSwiper:before {
        left: 0
    }

    .tourToJoinSwiper .swiper-slide>button {
        width: 100%;
        height: 2.75rem;
        color: #fff;
        background: #222;
        border: 0
    }

    .tourToJoinSwiper .swiper-button-next,
    .tourToJoinSwiper .swiper-button-prev {
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        background: #fff;
        border: 1px solid #262626;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: all 300ms
    }

    .tourToJoinSwiper .swiper-button-next,
    .tourToJoinSwiper:after {
        right: 0
    }

    .tourToJoinSwiper .swiper-button-prev {
        left: 0
    }

    .tourList-slide-info-date {
        padding: .5rem;
        background: #fff;
        position: absolute;
        top: 0;
        left: 0;
        display: flex;
        align-items: center
    }

    .tourList-slide-info-date svg {
        width: 1.25rem;
        height: auto
    }

    .our-motobike-slide-title span,
    .tourList-slide-info-date span {
        text-align: center;
        font-family: "Trip Sans";
        font-style: normal;
        line-height: 120%
    }

    .tourList-slide-info-date span {
        color: #262626;
        font-size: .875rem;
        font-weight: 700;
        margin-left: .5rem
    }

    .available-join>button {
        margin: 0 auto;
        margin-top: 1.75rem
    }

    .our-motobikes {
        margin-top: 6.25rem;
        position: relative
    }

    .our-motorbikes-arrow1 {
        position: absolute;
        width: 56.1875rem;
        right: 8.5rem;
        top: 1rem
    }

    .our-motorbikes-arrow2 {
        position: absolute;
        width: 41.0625rem;
        left: 8.5rem;
        top: 2.75rem
    }

    .our-motobikes-header {
        display: flex;
        justify-content: space-between
    }

    .customer-satisfaction-heading .section-title,
    .maybe-ydk-heading p,
    .our-motobikes-header .section-title {
        color: #1a1a1a
    }

    .available-join>button,
    .our-motobikes-header button {
        width: 8.6875rem;
        height: 2.75rem;
        background: #f96515;
        border: 0;
        color: #fff
    }

    .ourMotobikeSwiper {
        width: 95.5rem;
        margin: 0 auto;
        margin-top: 1.87rem;
        padding: 0 4rem;
        z-index: 2;
        position: relative
    }

    .ourMotobikeSwiper:after,
    .ourMotobikeSwiper:before {
        content: "";
        background: #fff;
        height: 100%;
        position: absolute;
        top: 0;
        z-index: 3
    }

    .ourMotobikeSwiper:before {
        width: 4rem;
        left: 0
    }

    .ourMotobikeSwiper:after {
        width: 3.9rem;
        right: 0
    }

    .our-motobike-slide-title {
        display: flex;
        align-items: center;
        border-bottom: 1px solid #262626
    }

    .our-motobike-slide-title img {
        width: 6.1875rem;
        padding: 0 1.55rem;
        height: 2.625rem;
        object-fit: contain
    }

    .our-motobike-slide-title span {
        min-height: 6.1875rem;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #222;
        font-size: 1.25rem;
        font-weight: 800;
        border-left: 1px solid #262626;
        flex-grow: 1
    }

    .our-motobike-slide-picture {
        width: 22.4375rem;
        height: 20.125rem;
        position: relative
    }

    .our-motobike-slide-picture img {
        width: 100%;
        height: 100%
    }

    .our-motobike-slide-picture>img:first-child {
        object-fit: contain
    }

    .our-motobike-slide-picture-hover {
        position: absolute;
        top: 0;
        left: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        background: #fff;
        transition: all 300ms
    }

    .our-motobike-slide-picture:hover .our-motobike-slide-picture-hover {
        opacity: 1
    }

    .our-motobike-slide-right ul {
        list-style-type: none;
        color: #222;
        text-align: center;
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: .00875rem;
        flex-grow: 1;
        margin: 0;
        padding: 1rem
    }

    .our-motobike-slide-right ul li {
        display: block;
        font-weight: 400;
        color: #6a6a6a;
        position: relative;
        padding-left: 1.75rem
    }

    .our-motobike-slide-right ul li font:nth-child(1) {
        font-weight: 500;
        color: #222
    }

    .our-motobike-slide-right ul li:not(:first-child) {
        margin-top: .84rem
    }

    .our-motobike-slide-right ul li::before {
        content: "";
        display: inline-block;
        width: 1.25rem;
        height: 1.25rem;
        background: url(/wp-content/uploads/2024/05/Circle_Check-1.svg);
        background-repeat: no-repeat;
        background-position: center center;
        background-size: contain;
        margin-right: .5rem;
        position: absolute;
        top: 0;
        left: 0
    }

    .contact-btn svg,
    .detail-btn svg {
        width: 1rem;
        height: auto;
        margin-left: .5rem
    }

    .contact-btn,
    .detail-btn {
        width: 50%;
        height: 2.875rem;
        color: #262626;
        border-top: 1px solid #262626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: 0 0;
        transition: all 300ms
    }

    .booknow-btn {
        width: 100%;
        height: 2.875rem;
        border: 0
    }

    .booknow-btn,
    .contact-btn:hover,
    .detail-btn:hover {
        color: #fff;
        background: #222
    }

    .ourMotobikeSwiper .swiper-slide {
        display: flex;
        border: 1px solid #262626;
        background: #fff
    }

    .our-motobike-slide-left {
        width: 22.4375rem
    }

    .our-motobike-slide-right {
        width: calc(100% - 22.4375rem);
        border-left: 1px solid #262626;
        display: flex;
        flex-direction: column
    }

    .our-motobike-btn {
        display: flex;
        flex-wrap: wrap
    }

    .ourMotobikeSwiper .swiper-button-next,
    .ourMotobikeSwiper .swiper-button-prev {
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        background: #fff;
        border: 1px solid #262626;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: all 300ms
    }

    .ourMotobikeSwiper .swiper-button-next {
        right: 0
    }

    .ourMotobikeSwiper .swiper-button-prev {
        left: 0
    }

    .maybeYdkSwiper .swiper-button-next path,
    .maybeYdkSwiper .swiper-button-prev path,
    .ourMotobikeSwiper .swiper-button-next path,
    .ourMotobikeSwiper .swiper-button-prev path {
        transition: all 300ms
    }

    .ourMotobikeSwiper .swiper-button-next:hover,
    .ourMotobikeSwiper .swiper-button-prev:hover {
        background: #f96515;
        border-color: transparent
    }

    .our-motorbikes-title2 {
        color: #1a1a1a;
        text-align: right;
        margin: 0 auto;
        margin-top: 2rem;
        width: 87.5rem !important
    }

    .maybe-ydk {
        margin-top: 6.25rem !important
    }

    .maybe-ydk-heading {
        display: flex;
        justify-content: space-between
    }

    .maybe-ydk-heading button {
        padding: .62rem 1.65rem;
        background: #f96515;
        color: #fff;
        border: 0
    }

    .maybe-ydk-list {
        margin-top: 1.75rem;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        grid-template-rows: 12.76331rem 12.76331rem;
        gap: .125rem
    }

    .maybeYdkSwiper {
        grid-area: 1/1/3/3;
        width: 100%
    }

    .maybe-ydk-item,
    .maybe-ydk-item-hover {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-around;
        padding: 1.5rem
    }

    .maybe-ydk-item-hover {
        background: linear-gradient(180deg, rgba(227, 92, 19, .6) 35.95%, #ca4700 100%);
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        opacity: 0;
        visibility: hidden;
        justify-content: space-between;
        align-items: end;
        transition: all 300ms
    }

    .maybeYdkSwiper .swiper-slide {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-around;
        padding: 1.5rem
    }

    .maybe-ydk-item:before,
    .maybe-ydk-item>img,
    .maybeYdkSwiper .swiper-slide:before,
    .maybeYdkSwiper .swiper-slide>img {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        object-fit: cover
    }

    .maybe-ydk-item:before,
    .maybeYdkSwiper .swiper-slide:before {
        content: "";
        background: linear-gradient(180deg, transparent 62.3%, #000 100%);
        z-index: 2
    }

    .maybeYdkSwiper .maybeYdk-category {
        height: 19.22919rem;
        position: relative;
        z-index: 3
    }

    .maybe-ydk-item .maybeYdk-category {
        height: 6.96713rem;
        position: relative;
        z-index: 3
    }

    .maybeYdk-category::before {
        content: "";
        position: absolute;
        width: .125rem;
        height: 100%;
        top: 0;
        left: 0;
        background: linear-gradient(180deg, #fff .98%, rgba(255, 255, 255, 0) 99.32%)
    }

    .maybeYdk-category>div {
        color: #262626;
        font-family: "Trip Sans";
        font-size: .75rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: .00375rem;
        padding: .25rem .38rem;
        background: rgba(255, 255, 255, .9);
        backdrop-filter: blur(2px);
        width: fit-content
    }

    .maybeYdkSwiper .swiper-slide .maybeYdk-title {
        width: 17.125rem
    }

    .maybe-ydk-item .maybeYdk-title,
    .maybeYdkSwiper .swiper-slide .maybeYdk-title {
        color: #fff;
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: .00875rem;
        z-index: 3
    }

    .maybe-ydk-item-hover svg {
        width: 1.25rem;
        height: auto;
        position: relative;
        z-index: 4
    }

    .maybe-ydk-item-hover img {
        width: 100%;
        transform: translatex(-100%);
        transition: all 500ms
    }

    .maybe-ydk-item:hover .maybe-ydk-item-hover,
    .maybeYdkSwiper .swiper-slide:hover .maybe-ydk-item-hover {
        opacity: 1;
        visibility: visible
    }

    .maybe-ydk-item:hover .maybe-ydk-item-hover img,
    .maybeYdkSwiper .swiper-slide:hover .maybe-ydk-item-hover img {
        transform: translatex(0)
    }

    .maybeYdkSwiper .swiper-button-next:after,
    .maybeYdkSwiper .swiper-button-prev:after {
        display: none
    }

    .maybeYdkSwiper .swiper-button-next,
    .maybeYdkSwiper .swiper-button-prev {
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        background: #fff;
        border: 1px solid #262626;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: all 300ms;
        right: 1.5rem;
        top: auto;
        bottom: 1.53rem;
        transform: translate(0)
    }

    .maybeYdkSwiper .swiper-button-prev {
        left: auto;
        right: 8rem
    }

    .maybeYdkSwiper .swiper-button-next:hover,
    .maybeYdkSwiper .swiper-button-prev:hover {
        background: #262626
    }

    .maybeYdkSwiper .swiper-pagination {
        color: #fff;
        font-family: "Trip Sans";
        font-size: 1rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: .01rem;
        bottom: 2.5rem;
        width: fit-content;
        left: auto;
        right: 5.5rem
    }

    .faq {
        display: flex;
        margin-top: 6.25rem !important;
        position: relative
    }

    .faq-main-picture {
        width: 29.5rem;
        position: absolute;
        top: 0;
        left: 0
    }

    .faq .section-title {
        margin-bottom: 1.5rem
    }

    .faq-list {
        display: flex;
        justify-content: space-between
    }

    .faq-list-left,
    .faq-list-right {
        width: 28.125rem
    }

    .faq.box-container .faq-container .faq-item {
        margin-bottom: 2.5rem
    }

    .faq-item.faq-item-active .faq-item-visible {
        border-color: #e35c13
    }

    .faq-item.active h3,
    .faq-item.faq-item-active .faq-item-visible span {
        color: #e35c13
    }

    .faq-item.faq-item-active .faq-item-visible .faq-item-btn svg:nth-child(1) {
        visibility: visible;
        opacity: 1
    }

    .faq-item.faq-item-active .faq-item-visible .faq-item-btn svg:nth-child(2) {
        visibility: hidden;
        opacity: 0
    }

    .faq.box-container .faq-container {
        margin-left: auto
    }

    .faq.box-container .faq-container .faq-item .faq-item-visible {
        height: fit-content;
        cursor: pointer
    }

    .faq.box-container .faq-container .faq-item .content-faq {
        height: 0;
        transition: all .5s;
        margin-top: 16px;
        font-size: .875rem
    }

    .faq-list .faq-item .faq-item-visible span {
        height: 3em
    }

    .faq-list-left {
        margin-right: 1.5rem
    }

    .faq-item {
        position: relative;
        width: 28.125rem;
        overflow: hidden;
        padding: 0;
        transition: padding 300ms
    }

    .faq-item span {
        color: #6a6a6a;
        font-family: "Trip Sans";
        font-size: 1rem;
        font-style: normal;
        font-weight: 700;
        line-height: 150%;
        letter-spacing: .0125rem
    }

    .faq-item-visible {
        display: flex;
        justify-content: space-between;
        padding-bottom: .5rem;
        border-bottom: 1px solid #6a6a6a
    }

    .faq-item-btn {
        position: relative;
        width: 1.25rem;
        height: 1.25rem
    }

    .faq-item-btn>svg:nth-child(1),
    .faq-item-btn>svg:nth-child(2) {
        position: absolute;
        width: 1.25rem;
        opacity: 0;
        top: 0;
        left: 0;
        visibility: hidden
    }

    .faq-item-btn>svg:nth-child(2) {
        opacity: 1;
        visibility: visible;
        cursor: pointer
    }

    .faq-item>p {
        color: #454545;
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: .00219rem;
        padding-top: .5rem
    }

    .faq-item.active .faq-item-btn>svg:nth-child(1) {
        opacity: 1;
        visibility: visible
    }

    .faq-item.active .faq-item-btn>svg:nth-child(2) {
        opacity: 0;
        visibility: hidden
    }

    .best-vietname-mb {
        width: 72.5625rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 3.21rem !important;
        margin-bottom: 6.25rem !important
    }

    .best-vietname-mb>.best-content>h2 {
        color: #1a1a1a;
        text-align: center;
        font-family: "Trip Sans";
        font-size: 2.25rem;
        font-style: normal;
        font-weight: 900;
        line-height: 110%;
        letter-spacing: .0225rem;
        margin: 1rem 0
    }

    .best-vietname-mb>div:first-child h2 {
        display: none
    }

    .best-vietname-mb>.best-content {
        height: 10.875rem;
        overflow: hidden;
        position: relative;
        width: 72.5625rem;
        display: flex;
        flex-direction: column;
        margin: 0 auto;
        margin-top: 1.25rem;
        background: #fff;
        box-shadow: rgba(17, 34, 57, .1)0-50px 30px;
        border-radius: .25rem;
        text-align: justify;
        padding: 1.875rem
    }

    .best-vietname-mb>.best-content h2.section-title-mobile {
        margin-top: 3rem;
        margin-bottom: 1rem;
        width: 100%;
        text-align: center
    }

    .best-vietname-mb>.best-content h3 {
        margin-top: 1rem;
        margin-bottom: .75rem
    }

    .best-vietname-mb>.best-content p {
        margin: .25rem 0
    }

    .best-vietname-mb .best-content>ul,
    .best-vietname-mb p,
    .best-vietname-mb p>span {
        color: #454545;
        font-family: "Trip Sans" !important;
        font-size: .875rem;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: .00219rem
    }

    .best-vietname-mb>.best-content::before {
        display: block;
        width: 100%;
        height: 100%;
        visibility: visible;
        content: "";
        position: absolute;
        top: 4rem;
        left: 0;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0)0, rgba(255, 255, 255, .98) 97.92%)
    }

    .best-vietname-mb>.best-content.active {
        height: fit-content
    }

    .best-vietname-mb>.best-content.active::before {
        visibility: hidden
    }

    .best-vietname-mb button:last-child {
        flex-direction: column-reverse
    }

    .best-vietname-mb button {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 1.75rem;
        color: #262626;
        font-family: "Trip Sans";
        font-size: .875rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: .00875rem;
        background: 0 0;
        border: 0;
        cursor: pointer
    }

    .best-vietname-mb button:nth-child(4) {
        display: none
    }

    .best-vietname-mb button svg {
        margin-bottom: -.25rem
    }

    .customer-satisfaction {
        margin-top: 6.25rem !important
    }

    .elfsight-app-8f488444-9f35-4dc1-ba18-21347a1d6f44 {
        margin-top: 2rem
    }

    .customer-satisfaction-heading {
        display: flex;
        justify-content: space-between
    }

    .customer-satisfaction-heading h2 {
        color: #1a1a1a;
        width: 27.5rem
    }

    .customer-satisfaction-btn {
        display: flex
    }

    .customer-satisfaction-btn>button:nth-child(1) {
        padding: 0 .88rem;
        height: 3rem;
        color: #fff;
        background: #262626;
        border: 1px solid #a9a9a9
    }

    .customer-satisfaction-btn>button:nth-child(2) {
        padding: 0 .88rem;
        height: 3rem;
        border: 1px solid #a9a9a9;
        border-left: 0;
        background: #fff
    }

    .customer-satisfaction-btn>button:nth-child(2)>img {
        width: auto;
        height: 1.5rem
    }

    .about-mte-btn-mb,
    .about-mte-description-button-mb,
    .about-mte-vid-mobile,
    .faq-main-picture-mobile,
    .ourList-title-mb,
    .tour-info-btn-mb,
    .tourList-filter-category {
        display: none
    }

    @media only screen and (max-width:767px) {

        .amazingDestinationSwiper>p,
        .best-vietname-mb p>span,
        .best-vietname-mb p>span strong .best-vietname-mb .best-content>ul,
        .best-vietname-mb>.best-content p {
            font-size: 3.73333rem
        }

        .best-vietname-mb>.best-content h2 {
            display: none;
            font-size: 4.5rem
        }

        .best-vietname-mb>div:first-child h2 {
            display: block
        }

        .homepageBannerSwiper .swiper-button-next,
        .homepageBannerSwiper .swiper-button-prev {
            width: 8.96rem;
            height: 8.96rem
        }

        .homepageBannerSwiper .swiper-button-next svg,
        .homepageBannerSwiper .swiper-button-prev svg {
            width: 4.48rem
        }

        .top-banner,
        .why-we-are button {
            display: none
        }

        .banner-search-tour {
            width: 100%;
            flex-wrap: wrap;
            bottom: 0
        }

        .banner-search-tour-input {
            height: 21.6rem;
            background: #fff;
            padding: 4.27rem;
            border: 1px solid #000;
            z-index: 2
        }

        .banner-search-tour-input:nth-child(1),
        .banner-search-tour-input:nth-child(2) {
            width: 50%
        }

        .banner-search-tour-input:nth-child(n+3) {
            width: 100%
        }

        .banner-button-search-tour {
            width: 100%
        }

        .banner-search-tour-input-title img {
            height: 5.33333rem
        }

        .banner-search-tour-input-title span {
            color: #a9a9a9;
            font-size: 3.2rem;
            letter-spacing: .016rem;
            margin-left: 2.13rem
        }

        .banner-search-tour-input-label {
            color: #262626;
            letter-spacing: .03733rem;
            font-size: 3.73333rem;
            margin-top: 3.2rem
        }

        .banner-button-search-tour {
            height: 14.93333rem;
            font-size: 3.73333rem;
            background: #222;
            color: #fff
        }

        .banner-search-tour-input-choose div {
            padding: 4.27rem;
            font-size: 3.73333rem;
            background: #222;
            color: #fff
        }

        .why-we-are {
            padding: 16rem 0
        }

        .about-mte-description-item p,
        .why-we-are-item-title {
            font-size: 3.73333rem
        }

        .why-we-are-list {
            flex-wrap: wrap
        }

        .why-we-are-item {
            width: 43.73333rem
        }

        .why-we-are-item-img {
            width: 14.93333rem;
            height: 14.93333rem;
            object-fit: contain;
            margin-top: 5.2rem
        }

        .why-we-are-item-description {
            font-size: 3.2rem;
            letter-spacing: .016rem;
            margin-top: 3.2rem
        }

        .why-we-are-item-line {
            height: .8rem;
            width: 2.93333rem;
            margin-top: 3.2rem
        }

        .why-we-are-item:nth-child(n+3) {
            padding-top: 6.4rem;
            margin-top: 6.4rem;
            position: relative
        }

        .why-we-are-item:nth-child(n+3)::before {
            content: "";
            width: 125%;
            border: 1px solid #f1f1f1;
            position: absolute;
            top: 0;
            left: 0
        }

        .why-we-are {
            overflow: hidden
        }

        .about-mte-expert>div:nth-child(1) {
            flex-direction: column
        }

        .about-mte-left,
        .about-mte-title {
            width: 100%
        }

        .about-mte-vid {
            display: none
        }

        .about-mte-right {
            width: 100%
        }

        .about-mte-vid-mobile {
            display: block;
            width: 91.46667rem;
            height: 51.3656rem;
            margin-top: 10.02rem
        }

        .about-mte-vid-mobile iframe {
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        .about-mte-description {
            margin-top: 0;
            background: #262626;
            height: 65rem
        }

        .about-mte-description-wrapper {
            flex-direction: column;
            width: 100%;
            padding: 4.27rem
        }

        .about-mte-description {
            width: 100%;
            backdrop-filter: unset;
            position: relative;
            margin-bottom: -100rem
        }

        .about-mte-description-item {
            width: 100%;
            flex-direction: column
        }

        .about-mte-description-item:not(:first-child) p {
            background: linear-gradient(180deg, #f1f1f1 0, rgba(241, 241, 241, 0) 41.41%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent
        }

        .about-mte-description-item svg {
            width: 5rem;
            transform: rotate(90deg);
            margin-top: 3rem
        }

        .about-mte-description-item:not(:first-child) {
            margin-top: 3.5rem
        }

        .about-mte-description-button-mb {
            display: block;
            position: absolute;
            bottom: 5.33rem;
            width: 6.4rem;
            left: 50%;
            transform: translateX(-50%)
        }

        .about-mte {
            margin-bottom: 64rem
        }

        .aboutTextInfinite .swiper-slide {
            color: #c5c5c5;
            font-size: 9.86667rem
        }

        .most-popular-tour {
            margin-top: 16rem
        }

        .popularTours .swiper-slide {
            flex-direction: column;
            border: 1px solid #c5c5c5
        }

        .popularTours .main-picture {
            width: 100%;
            height: 65.9144rem
        }

        .popularTours .tour-info {
            width: 100%
        }

        .tour-info {
            display: flex;
            flex-direction: column
        }

        .tour-info-price,
        .tour-info-title {
            width: 85.33333rem;
            margin: 0 auto;
            padding-bottom: 2.67rem
        }

        .tour-info-title {
            font-size: 4.26667rem;
            margin-top: 2.67rem
        }

        .tour-info-price {
            font-weight: 400;
            margin-top: 2.13rem
        }

        .tour-info-price span {
            font-size: 5.33333rem;
            margin-left: 1.25rem;
            font-weight: 800
        }

        .tour-info-detail-item>img {
            height: 4.26667rem;
            margin-right: 1.07rem
        }

        .tour-info-detail-item>span,
        .tour-info-price {
            font-size: 3.73333rem;
            letter-spacing: .03733rem
        }

        .popularTours .swiper-button-next,
        .popularTours .swiper-button-prev {
            width: 8.53333rem;
            height: 8.53333rem;
            top: 30%
        }

        .popularTours .swiper-button-next svg,
        .popularTours .swiper-button-prev svg,
        .tourList-category-short-description-item img {
            width: 4.26667rem
        }

        .tour-info-detail>.tour-info-detail-item:not(:first-child) {
            margin-top: 2.27rem
        }

        .tour-info-thumbs {
            display: none
        }

        .tour-info-detail {
            width: 85.33333rem;
            margin: 0 auto;
            margin-top: 2.67rem;
            border-bottom: 0;
            display: flex;
            flex-direction: column
        }

        .tour-info-detail .tour-info-detail-item:nth-child(2) {
            order: 1
        }

        .tour-btn-primary {
            background: #e35c13;
            color: #fff !important;
            width: 39.4333rem;
            height: 12.8rem
        }

        .tour-info-description p,
        a.tour-btn-secondary {
            display: none !important
        }

        .tour-info-btn {
            margin-top: 4.8rem
        }

        .popularTours .tour-info {
            padding: 0
        }

        .ppTour-tripad-logo,
        .tour-info-detail-item button,
        .tourList-category-left-container .arrow-down {
            display: none
        }

        .ppTours {
            margin-top: 5.33rem
        }

        .tour-info-btn-mb {
            display: block;
            flex-grow: 1;
            background: #fff;
            border: 0
        }

        .popularTours {
            padding-bottom: 7.5rem
        }

        .popularTours .swiper-pagination .swiper-pagination-bullet {
            width: 2.13333rem;
            height: 2.13333rem
        }

        .tourList-category {
            flex-direction: column;
            width: 100%;
            padding-left: 0
        }

        .tourList-category-left {
            width: 91.66667rem;
            margin: 0 auto
        }

        .tourList-category-short-description {
            width: 100%
        }

        .tourList-category-short-description-item span,
        .tourList-category-short-description>div p {
            font-size: 3.2rem;
            letter-spacing: .016rem
        }

        .tourList-category-short-description .percent,
        .tourList-category-short-description .year {
            font-size: 3.2rem;
            letter-spacing: .016rem;
            margin-left: 2.4rem
        }

        .tourList-category-short-description>div {
            display: flex;
            flex-wrap: wrap;
            padding: 2.13rem
        }

        .tourList-category-short-description>div>div:nth-child(2) {
            width: 55%
        }

        .tourList-category-short-description>div>div:nth-child(3) {
            flex-grow: 1;
            padding-left: 2.13rem;
            border-left: 1px solid rgba(197, 197, 197, .4)
        }

        .tourList-category-short-description button {
            height: 11.73333rem
        }

        .tourList-category-short-description>div>div {
            padding-top: 2.13rem;
            justify-content: flex-start
        }

        .tourListSwiper {
            margin-top: 4.27rem;
            margin-left: 0;
            padding-left: 4.27rem;
            padding-right: 0;
            width: 100%
        }

        .tourList-slide-info-img {
            height: 57.86667rem
        }

        .tour-item-price,
        .tourList-slide-info .tour-item-title {
            font-size: 4.26667rem;
            letter-spacing: .05333rem;
            width: 74.1333rem
        }

        .tour-item-price {
            padding-bottom: 2.67rem;
            margin-top: 2.13rem
        }

        .tour-item-price span {
            font-size: 4.26667rem;
            letter-spacing: .05333rem;
            margin-left: 1.25rem
        }

        .tourList-slide-info .tour-item-title {
            padding: 0;
            margin: 0 auto;
            margin-top: 2.6rem
        }

        .tour-info-list {
            width: 74.1333rem;
            padding: 2.67rem 0 4.8rem;
            display: flex;
            flex-direction: column
        }

        .tourList-category-short-description>div>div:nth-child(2) {
            margin-bottom: 0
        }

        .tour-item-btn {
            height: 12.8rem
        }

        .tour-item-btn>button {
            width: 85%;
            background: #e35c13
        }

        .amazing-destination-item-info p a,
        .tour-item-btn>button a,
        .tourToJoinSwiper .tour-item-btn>button a {
            color: #fff
        }

        .tour-item-btn>div svg {
            width: 4.6rem
        }

        .customize-your-tour {
            position: relative;
            padding: 5.33rem 4.27rem 10rem;
            overflow: hidden
        }

        .customize-your-tour .box-container {
            position: relative;
            z-index: 4;
            justify-content: center;
            flex-direction: column
        }

        .customize-your-tour-text {
            font-size: 6.4rem;
            display: flex;
            flex-direction: column
        }

        .customize-your-tour-text>span {
            width: 100%;
            padding: 0 20rem;
            text-align: center
        }

        .customize-your-tour-text p {
            width: 100%;
            font-size: 3.73333rem;
            text-align: center;
            margin-top: 4.27rem
        }

        .customize-your-tour button {
            width: 46.13333rem;
            height: 46.13333rem;
            background: 0 0;
            backdrop-filter: blur(3px);
            margin-top: 38rem;
            position: relative;
            z-index: 5
        }

        .tourList-category-short-description>div>div:nth-child(3)>span {
            font-size: 3.2rem !important;
            margin-left: 1.2rem
        }

        .customize-your-tour button span {
            font-size: 5.33333rem;
            color: #fff;
            position: relative;
            z-index: 5
        }

        .customize-your-tour button::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 105%;
            height: 105%;
            background: linear-gradient(180deg, #fff 0, transparent 100%);
            border-radius: 50%
        }

        .customize-your-tour button::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 89, 0, .8);
            border-radius: 50%
        }

        .customize-your-tour-text img {
            order: 3;
            transform: rotate(90deg);
            height: .75rem;
            margin-left: 10rem;
            width: 80%
        }

        .customize-your-tour-overlay {
            background: linear-gradient(180deg, #010101 0, rgba(12, 12, 12, .54) 50.02%)
        }

        .customize-your-tour-img-absolute {
            width: 140%;
            left: 50%;
            transform: translateX(-45%)
        }

        .available-join {
            width: 100%;
            margin-top: 16rem
        }

        .available-join>p {
            font-size: 3.73333rem;
            letter-spacing: .00933rem;
            margin-top: 3.2rem;
            padding: 0 2.67rem
        }

        .available-join-time {
            width: 100%
        }

        .available-join-time-heading span {
            font-size: 5.33333rem;
            font-weight: 800
        }

        .available-join-time-heading {
            justify-content: center;
            margin-top: 6.4rem
        }

        .available-join-time-heading>span:not(:first-child) {
            margin-left: 3.27rem
        }

        .available-join-time-heading svg {
            width: 4.26667rem;
            margin-left: 1.07rem
        }

        .available-join-time-item {
            width: 16rem;
            height: 16rem;
            flex-shrink: 0
        }

        .available-join-time-item-wrapper {
            width: 15.5rem;
            height: 15.5rem
        }

        .available-join-time-item-wrapper>div:nth-child(1) {
            font-size: 3.2728rem;
            letter-spacing: .0328rem
        }

        .available-join-time-item-wrapper svg {
            width: 1.47777rem;
            margin-top: .36rem
        }

        .available-join-time-item-wrapper img {
            height: 4.5rem
        }

        .available-join-time-list {
            margin-top: 6.4rem;
            padding-left: 4.27rem
        }

        .tourList-slide-info-date {
            padding: 2.13rem
        }

        .tourList-slide-info-date svg {
            width: 5.33333rem
        }

        .tourList-slide-info-date span {
            font-size: 3.73333rem;
            margin-left: 2.13rem
        }

        .tourToJoinSwiper {
            margin-top: 4.27rem
        }

        .tourToJoinSwiper .swiper-button-next,
        .tourToJoinSwiper .swiper-button-prev {
            display: none
        }

        .tourToJoinSwiper .tour-item-btn>button {
            background: #e35c13;
            color: #fff;
        }

        .available-join>button {
            width: 37.06667rem;
            height: 11.73333rem;
            margin-top: 5.33rem
        }

        .amazing-destinations {
            margin-top: 16rem
        }

        .amazing-destinations-input-title {
            font-size: 3.2rem;
            letter-spacing: .016rem;
            color: #828282
        }

        .amazing-destinations-select {
            flex-wrap: wrap
        }

        .amazing-destinations-select .amazing-destinations-input:nth-child(2) {
            order: 1;
            width: 100%;
            margin-top: 4.27rem
        }

        .amazing-destinations-select .amazing-destinations-input:nth-child(3) {
            width: 43.6rem;
            margin-top: 0;
            margin-left: 3.27rem
        }

        .amazing-destinations-input:nth-child(-n+2) {
            width: 44.13333rem
        }

        .amazing-destinations-input {
            flex-direction: column;
            align-items: start
        }

        .amazing-destinations-input-selected {
            width: 100%;
            height: 10.66667rem;
            justify-content: space-between;
            padding: 0 4.27rem;
            margin-left: 0;
            margin-top: 1.6rem
        }

        .amazing-destinations-input-selected span {
            font-size: 4.26667rem;
            letter-spacing: .01067rem
        }

        .amazing-destinations-input-selected svg {
            width: 4.26667rem;
            position: relative;
            z-index: 4
        }

        .amazing-destinations-input:nth-child(3) {
            margin-top: 4.27rem;
            width: 100%
        }

        .amazing-destinations-input-title.experience {
            display: none
        }

        .amazing-destinations-input ul {
            font-size: 3.73333rem;
            padding: 2.67rem
        }

        .amazingDestinationSwiper {
            margin-top: 5.33rem;
            height: 102.13333rem;
            padding-bottom: 7.5rem
        }

        .amazing-destination-item-info p {
            font-size: 4.26667rem;
            letter-spacing: .05333rem;
            color: #fff
        }

        .amazing-destination-item-info-2 img {
            width: auto;
            height: 4.26667rem
        }

        .amazing-destination-item-info-2>div>span {
            font-size: 3.73333rem;
            letter-spacing: .03733rem;
            color: #c5c5c5;
            margin-left: 2.13rem
        }

        .amazing-destination-item-info-2>div:not(:first-child) {
            margin-left: 9.6rem
        }

        .amazing-destination-item-info {
            position: static;
            border-bottom: 0
        }

        .amazing-destination-item-info-destination {
            right: auto;
            left: 4.27rem;
            bottom: auto;
            top: 6.4rem;
            padding: 1.6rem
        }

        .available-join-time-list {
            overflow-y: hidden;
            overflow-x: scroll
        }

        .available-join-time-item:not(:first-child) {
            margin-left: 5.33rem
        }

        .amazingDestinationSwiper .swiper-slide>div:nth-child(3) {
            position: static
        }

        .amazing-destination-item-info-destination span {
            font-size: 3.2rem;
            letter-spacing: .016rem;
            margin-left: 1.07rem
        }

        .amazingDestinationSwiper .swiper-slide {
            padding-bottom: 6.4rem
        }

        .amazing-destination-item-info-2 {
            margin-top: 3.2rem
        }

        .amazingDestinationSwiper .swiper-slide::before {
            content: "";
            width: .26667rem;
            height: 67.13333rem;
            position: absolute;
            top: 6.4rem;
            left: 4.27rem;
            background: rgba(255, 255, 255, .4);
            z-index: 3
        }

        .amazingDestinationSwiper .swiper-button-next,
        .amazingDestinationSwiper .swiper-button-prev,
        .tourListSwiper .swiper-button-next,
        .tourListSwiper .swiper-button-prev {
            display: none
        }

        .amazing-destinations>button {
            width: 37.06667rem;
            height: 11.73333rem;
            margin-top: 5.333rem
        }

        .amazingDestinationSwiper .swiper-pagination .swiper-pagination-bullet {
            width: 2.13333rem;
            height: 2.13333rem
        }

        .about-mte-btn-mb {
            display: flex;
            width: 91.46667rem;
            margin: 0 auto
        }

        .about-mte-btn-mb>button {
            width: 50%;
            height: 13.06667rem
        }

        .about-mte-btn-mb>button:nth-child(1) {
            background: #f96515;
            border: 0;
            color: #fff
        }

        .about-mte-btn-mb>button:nth-child(2) {
            border: 1px solid #f96515;
            background: #fff;
            color: #f96515
        }

        .about-mte-btn-mb>button:nth-child(2) svg {
            margin-left: 2.13rem
        }

        .ourList-title-mb {
            display: block
        }

        .tourList-filter-category {
            display: block;
            margin-top: 5.33rem
        }

        .tourList-filter-category-wrapper {
            display: flex;
            justify-content: space-between
        }

        .tourList-filter-category-item {
            width: 28.35555rem;
            height: 9.06667rem;
            color: #1d1d1d;
            background: #fff;
            border: 1px solid #1a1a1a;
            transition: all 300ms
        }

        .tourList-filter-category-item.active {
            background: #222;
            color: #fff
        }

        .tourList-category,
        .tourList-category-title {
            display: none
        }

        .tourList-category.active {
            display: block
        }

        .tourToJoinSwiper {
            width: 100%;
            padding-left: 4.27rem;
            padding-right: 0
        }
    }

    :root {
        --width-mobile: 767px
    }

    .menu-trigger,
    .tab-menu {
        display: none
    }

    @media screen and (min-width:768px) {
        .amazing-destination-item-info p {
            width: 65%
        }

        .maybeYdkSwiper.mb {
            display: none
        }
    }

    @media screen and (max-width:767px) {

        .footer-sec1 .footer-sec1-right,
        .maybeYdkSwiper.pc,
        footer .copyright {
            display: none
        }

        .menu-trigger {
            display: block;
            width: 9.33333rem
        }

        .ourMotobikeSwiper,
        .tourGuideSwiper {
            width: 100%;
            padding-left: 4.27rem
        }

        .footer-info-title {
            font-size: 3.2rem;
            margin-bottom: 1.8rem
        }

        .footer-sec1-left {
            width: 100%
        }

        .footer-sec1-left #inforFooterDropdown ul {
            flex-direction: row !important;
            flex-wrap: wrap;
            color: var(--greyscaletext-5, #f1f1f1);
            font-size: 3.73333rem;
            font-style: normal;
            font-weight: 700;
            letter-spacing: .03733rem;
            position: absolute;
            left: 0;
            width: 100%
        }

        #labelTourDropdownFooter,
        .footer-sec1 #inforFooterDropdown {
            position: relative;
            overflow: hidden;
            padding-bottom: 0;
            transition: all 300ms
        }

        #labelTourDropdownFooter #dropdownTourFooter {
            position: absolute;
            left: 0;
            width: 100%
        }

        .footer-sec1-left .footer-info-ul li,
        .footer-sec2 .footer-info-ul li {
            margin-bottom: 5.33rem;
            font-size: 3.73333rem;
            font-style: normal;
            font-weight: 700;
            letter-spacing: .03733rem
        }

        .footer-sec1-left .footer-info-ul li {
            width: 50%
        }

        .footer-info-ul {
            flex-direction: column;
            font-size: 3.73333rem;
            padding-top: 4.27rem
        }

        .footer-sec1 .footer-row-title,
        .footer-sec2 .footer-row-title,
        .footer-sec4 .footer-contact .footer-title-address {
            display: flex;
            justify-content: space-between
        }

        .footer-sec1 .footer-row-title svg,
        .footer-sec2 .footer-row-title svg {
            display: block
        }

        .footer-sec2 .footer-info-ul li {
            max-width: 100%
        }

        .footer-sec3 h2 {
            font-size: 7.3rem
        }

        .footer-sec4 {
            border: 0;
            flex-direction: column
        }

        .footer-sec4 .footer-sec4-left {
            width: 100%;
            flex-wrap: wrap;
            justify-content: space-between
        }

        .footer-social-icon {
            height: 10.66667rem;
            width: 10.66667rem;
            margin-right: 3.2rem
        }

        .footer-social-icon svg {
            height: 9rem;
            width: auto;
            padding: 1.06667rem 2.93333rem
        }

        .footer-sec4-left>div {
            width: 43.73333rem;
            margin-bottom: 5.3rem;
            align-items: center
        }

        .footer-social-text span {
            font-size: 3.2rem
        }

        .best-vietname-mb button,
        .footer-social-text h3 {
            font-weight: 800;
            font-style: normal;
            line-height: 120%
        }

        .footer-social-text h3 {
            font-size: 4.26667rem;
            letter-spacing: .05333rem
        }

        .footer-sec4 .footer-contact {
            display: block;
            margin-top: 8rem
        }

        .footer-sec4 .copyright-mobile {
            display: block;
            color: var(--greyscaletext-5, #f1f1f1);
            font-family: Trip Sans;
            font-size: 3.2rem;
            font-style: normal;
            font-weight: 400;
            line-height: 120%;
            letter-spacing: .016rem;
            margin-bottom: 6.4rem
        }

        .footer-sec4-right {
            margin-bottom: 5rem
        }

        .footer-sec4-right img {
            height: 42rem
        }

        .footer-contact>div {
            margin-bottom: 6.4rem
        }

        .best-vietname-mb .section-title,
        .faq-main-picture {
            display: none
        }

        .faq-main-picture-mobile {
            display: block;
            width: 37.34133rem;
            height: 36.51653rem;
            flex-shrink: 0;
            transform: scaleX(-1)
        }

        .best-vietname-mb {
            width: 100% !important;
            padding: 0 5.46667rem;
            margin-top: 3.21rem !important;
            margin-bottom: 6.25rem !important
        }

        .best-vietname-mb div {
            /*         display: flex; */
            justify-content: space-between;
            align-items: center;
            width: 100%
        }

        .best-vietname-mb .section-title-mobile {
            display: block;
            color: #1a1a1a;
            text-align: start;
            font-size: 6.4rem;
            font-style: normal;
            font-weight: 800;
            line-height: 120%;
            letter-spacing: .0225rem
        }

        .best-vietname-mb button,
        .best-vietname-mb p {
            font-size: 3.73333rem;
            letter-spacing: .03733rem
        }

        .best-vietname-mb p {
            font-style: normal;
            letter-spacing: .00219rem
        }

        .best-vietname-mb>.best-content {
            width: 100%;
            margin-top: 1.25rem;
            height: 41.06667rem;
            overflow: hidden;
            position: relative
        }

        .faq-container,
        .faq-list .faq-item {
            width: 100%
        }

        .faq-item-btn {
            width: 5.33333rem;
            height: 5.33333rem
        }

        .faq-item-btn>svg:nth-child(1),
        .faq-item-btn>svg:nth-child(2) {
            width: 5.33333rem
        }

        .faq-list {
            flex-direction: column;
            width: 100%
        }

        .faq-item span,
        .faq-item>p {
            font-size: 4.26667rem;
            font-style: normal;
            font-weight: 800;
            line-height: 150%;
            letter-spacing: .05333rem
        }

        .faq-item>p {
            font-size: 3.73333rem;
            font-weight: 400;
            letter-spacing: .00933rem;
            padding-top: .5rem
        }

        .faq-item-visible {
            padding-bottom: 2.13rem
        }

        .tour-guide-header {
            flex-direction: column
        }

        .tour-guide-header p.section-title {
            width: 100%;
            font-size: 6.4rem;
            font-style: normal;
            font-weight: 800;
            line-height: 120%
        }

        .tour-guide-header p:not(.section-title) {
            font-size: 3.73333rem;
            font-weight: 400;
            line-height: 150%;
            letter-spacing: .00933rem;
            padding-right: 0;
            margin-top: 4rem
        }

        .our-motobikes-header button,
        .tour-guide-header button,
        .tourGuideSwiper .swiper-button-next,
        .tourGuideSwiper .swiper-button-prev {
            display: none
        }

        .tour-guide-picture {
            height: 70rem;
            position: relative
        }

        .tour-guide-name {
            margin-bottom: 1.34rem;
            margin-top: 2.13rem;
            font-size: 4.26667rem;
            font-weight: 800;
            letter-spacing: .05333rem
        }

        .tour-guide-year-experience img {
            width: 7.46667rem
        }

        .tour-guide-year-experience>span:nth-child(2) {
            font-size: 3.73333rem !important;
            font-style: normal;
            font-weight: 400;
            line-height: 120%;
            letter-spacing: .03733rem
        }

        .tour-guide-year-experience>span:nth-child(3) {
            font-size: 3.73333rem;
            font-weight: 800;
            line-height: 120%;
            letter-spacing: .03733rem
        }

        .tour-guide-year-experience {
            padding: 1.86rem
        }

        .our-motobikes-header,
        .ourMotobikeSwiper .swiper-slide {
            flex-direction: column
        }

        .our-motobikes-header h2:nth-child(1) {
            font-size: 5.33333rem;
            font-style: normal;
            font-weight: 800;
            line-height: 120%
        }

        .our-motorbikes-title2 {
            display: none !important
        }

        .our-motorbikes-title2-mobile {
            display: block;
            color: var(--greyscaletext-40, #6a6a6a) !important;
            font-family: Trip Sans;
            font-size: 4.26667rem;
            font-style: normal;
            font-weight: 500;
            line-height: 120%;
            letter-spacing: .05333rem;
            margin-bottom: 5rem
        }

        .maybe-ydk-heading button,
        .our-motorbikes-arrow1 {
            display: none
        }

        .our-motobike-slide-title {
            flex-direction: column;
            border-right: 1px solid #262626;
            border-bottom: none;
            width: 11.46667rem;
            height: 51.46667rem
        }

        .our-motobike-slide-title span {
            border-left: none;
            transform: rotate(270deg);
            transform-origin: center;
            font-size: 3.73333rem;
            font-style: normal;
            font-weight: 800;
            line-height: 120%;
            letter-spacing: .03733rem;
            width: 30rem
        }

        .our-motobike-slide-title img {
            width: 8.652rem;
            height: 7.47467rem
        }

        .our-motobike-slide-title .item-image-our-motobike {
            display: flex;
            padding: 2.06027rem 2.07653rem 2.66507rem 1.47147rem;
            justify-content: center;
            align-items: center;
            border-bottom: 1px solid #1a1a1a
        }

        .our-motobike-slide-left {
            width: 100%;
            display: flex
        }

        .our-motobike-slide-picture {
            width: 100%;
            height: 51.46667rem
        }

        .our-motobike-slide-right {
            width: 100%;
            border-top: 1px solid #262626;
            border-left: none
        }

        .our-motobike-slide-right ul {
            font-size: 3.2rem;
            font-style: normal;
            font-weight: 800;
            line-height: 120%;
            letter-spacing: .016rem;
            padding: 3.2rem
        }

        .our-motobike-slide-right ul li {
            padding-left: 6.4rem
        }

        .our-motobike-slide-right ul li::before {
            width: 4.26667rem;
            height: 4.26667rem
        }

        .our-motobike-slide-right ul li:not(:first-child) {
            margin-top: 2.13rem
        }

        .contact-btn-mobile {
            font-size: 3.73333rem;
            display: flex;
            height: 11.73333rem;
            padding: 1.66667rem 3.33333rem;
            justify-content: center;
            align-items: center
        }

        .contact-btn-mobile svg {
            width: 4.26667rem;
            margin-left: 2rem
        }

        .booknow-btn,
        .contact-btn-mobile,
        .maybeYdk-category>div {
            font-style: normal;
            font-weight: 800;
            line-height: 120%
        }

        .booknow-btn {
            border: 1px solid var(--greyscaletext-80, #262626);
            background: var(--orange-orange-600, #e35c13);
            display: flex;
            width: 100%;
            height: 12.26667rem;
            padding: 2.66667rem 6.13333rem;
            justify-content: center;
            align-items: center;
            font-size: 3.73333rem
        }

        .our-motobikes .swiper-button-next,
        .our-motobikes .swiper-button-prev {
            display: none !important
        }

        .maybe-ydk {
            margin: 6.25rem 0 !important;
            width: 100% !important
        }

        .maybe-ydk-list {
            display: block
        }

        .maybe-ydk-list .maybeYdkSwiper {
            height: 71.73333rem !important
        }

        .maybe-ydk .button-seeall-mobile button,
        .maybe-ydk-heading p {
            text-align: center;
            font-family: Trip Sans;
            font-style: normal;
            font-weight: 800;
            line-height: 120%
        }

        .maybe-ydk-heading p {
            width: 100%;
            font-size: 6.4rem
        }

        .maybe-ydk-item {
            display: none
        }

        .maybe-ydk-item,
        .maybeYdkSwiper .swiper-slide {
            padding: 1.5rem 6.5rem
        }

        .maybeYdkSwiper .maybeYdk-category {
            height: 40.22919rem;
            position: relative;
            z-index: 3
        }

        .maybeYdkSwiper .swiper-button-next {
            top: 56%;
            right: 4%;
            transform: translateY(-56%)
        }

        .maybeYdkSwiper .swiper-button-prev {
            top: 56%;
            left: 4%;
            transform: translateY(-56%)
        }

        .maybeYdkSwiper .swiper-pagination {
            display: none
        }

        .maybeYdkSwiper .swiper-button-next,
        .maybeYdkSwiper .swiper-button-prev {
            width: 8.53333rem;
            height: 8.53333rem
        }

        .maybeYdkSwiper .swiper-button-next svg,
        .maybeYdkSwiper .swiper-button-prev svg {
            width: 4.5rem
        }

        .maybeYdk-category>div {
            font-size: 3.2rem;
            letter-spacing: .016rem;
            padding: 1.06667rem 1.6rem;
            backdrop-filter: blur(2px);
            width: fit-content
        }

        .maybeYdkSwiper .swiper-slide .maybeYdk-title {
            width: 72.125rem
        }

        .maybe-ydk-item .maybeYdk-title,
        .maybeYdkSwiper .swiper-slide .maybeYdk-title {
            font-size: 3.73333rem;
            font-style: normal;
            font-weight: 800;
            line-height: 120%;
            letter-spacing: .03733rem
        }

        .maybe-ydk .button-seeall-mobile {
            display: flex;
            justify-content: center;
            margin-top: 5.33rem
        }

        .maybe-ydk .button-seeall-mobile button {
            display: flex;
            width: 37.06667rem;
            height: 11.73333rem;
            padding: 2.66667rem 5.33333rem;
            justify-content: center;
            align-items: center;
            gap: 2.13333rem;
            border: 1px solid var(--orange-orange-500, #f96515);
            background: var(--orange-orange-500, #f96515);
            color: var(--greyscaletext-0, #fff);
            font-size: 3.73333rem
        }

        .tab-menu {
            display: block !important;
            width: 100vw;
            height: 100vh;
            position: fixed;
            top: 0;
            z-index: 99;
            color: #fff;
            background-image: url(/wp-content/uploads/2024/05/z4811794970116_ab66f21ce7389d7d822c87cf5d5ff8cf-1.webp);
            background-repeat: no-repeat;
            background-size: cover;
            transform: translateX(-100%);
            transition: all 400ms
        }

        .tab-menu .layout-tab {
            position: relative;
            padding-top: 3.2rem
        }

        .tab-menu .layout-tab::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, .5);
            z-index: -1
        }

        .menu-search,
        .tab-menu .header-logo {
            display: flex;
            width: 100%;
            padding: 0 3.2rem
        }

        .tab-menu .header-logo {
            justify-content: space-between
        }

        .tab-menu .header-logo img {
            width: 13.33333rem;
            height: 10.6896rem
        }

        .tab-menu .header-logo svg {
            width: 9.33333rem;
            height: 9.33333rem
        }

        .menu-search {
            margin-top: 7.33rem;
            margin-bottom: 5.33rem
        }

        .menu-search input {
            background: 0 0;
            color: #fff;
            border: 1px solid var(--greyscaletext-5, #f1f1f1);
            flex: 1;
            border-radius: 0;
            padding-left: 3.73rem
        }

        .menu-search input,
        .menu-search input::placeholder {
            color: var(--greyscaletext-5, #f1f1f1);
            font-family: Trip Sans;
            font-size: 3.73333rem;
            font-style: normal;
            font-weight: 400;
            line-height: 120%;
            letter-spacing: .03733rem
        }

        .menu-search .icon-search {
            background: #fff;
            display: flex;
            width: 13.86667rem;
            height: 13.86667rem;
            padding: 1.33333rem;
            align-items: center;
            justify-content: center
        }

        .tab-menu .item-tab-menu {
            border: 1px solid #fff;
            height: 12.8rem;
            width: 100%;
            background-repeat: no-repeat;
            background-size: cover
        }

        .tab-menu .item-tab-menu:nth-child(1) {
            background-image: url(/wp-content/uploads/2024/05/1.webp)
        }

        .tab-menu .item-tab-menu:nth-child(2) {
            background-image: url(/wp-content/uploads/2024/05/2.webp)
        }

        .tab-menu .item-tab-menu:nth-child(3) {
            background-image: url(/wp-content/uploads/2024/05/3.webp)
        }

        .tab-menu .item-tab-menu:nth-child(4) {
            background-image: url(/wp-content/uploads/2024/05/4.webp)
        }

        .tab-menu .item-tab-menu:nth-child(5) {
            background-image: url(/wp-content/uploads/2024/05/5.webp)
        }

        .tab-menu .item-tab-menu:nth-child(6) {
            background-image: url(/wp-content/uploads/2024/05/6.webp)
        }

        .tab-menu .item-tab-menu:nth-child(7) {
            background-image: url(/wp-content/uploads/2024/05/7.webp)
        }

        .tab-menu .item-tab-menu:nth-child(8) {
            background-image: url(/wp-content/uploads/2024/05/8.webp)
        }

        .tab-menu .item-tab-menu:nth-child(9) {
            background-image: url(/wp-content/uploads/2024/05/9.webp)
        }

        .tab-menu .item-tab-menu .item-text {
            position: relative;
            height: 100%;
            z-index: 10;
            background: linear-gradient(90deg, rgba(243, 85, 0, .95) 32.21%, rgba(255, 255, 255, 0) 100%);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-left: 4.27rem;
            color: var(--greyscaletext-0, #fff);
            font-family: Trip Sans;
            font-size: 5.33333rem;
            font-style: normal;
            font-weight: 900;
            line-height: 120%;
            letter-spacing: .21333rem
        }

        .tab-menu .item-tab-menu:not(:first-child) {
            margin-top: 3.2rem
        }

        .list-content-menu {
            height: calc(100vh - 7.33rem - 14rem - 18.3rem);
            overflow-y: auto;
            padding: 0 3.2rem
        }

        .tab-menu .contact-menu {
            margin-top: 12.8rem
        }

        .tab-menu .contact-menu .item-contact:not(:first-child) {
            margin-top: 6.4rem
        }

        .tab-menu .item-contact .title-address {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, .5);
            padding-bottom: 2.3rem
        }

        .tab-menu .item-contact .title-address h4,
        .tab-menu .item-contact h2 {
            font-family: Trip Sans;
            font-style: normal;
            font-weight: 800;
            line-height: 120%
        }

        .tab-menu .item-contact .title-address h4 {
            color: var(--greyscaletext-20, #a9a9a9);
            font-size: 3.2rem;
            letter-spacing: .016rem
        }

        .tab-menu .item-contact h2 {
            color: var(--greyscaletext-5, #f1f1f1);
            font-size: 3.73333rem;
            letter-spacing: .03733rem;
            margin-top: 2.13rem
        }

        .menu-social-contact {
            display: flex;
            margin-top: 6.4rem;
            margin-bottom: 15rem
        }

        .menu-social-contact .menu-social-contact-icon {
            display: flex;
            width: 10.66667rem;
            height: 10.66667rem;
            padding: 1.06667rem 2.93333rem;
            justify-content: center;
            align-items: center;
            gap: 1.06667rem;
            border-radius: 26.66667rem;
            background: var(--greyscaletext-5, #f1f1f1);
            margin-right: 5.33rem
        }

        footer {
            padding-bottom: 14rem
        }

        .bottom-tab {
            display: flex !important;
            background-color: #fff;
            position: fixed;
            bottom: 0;
            z-index: 99;
            width: 100vw;
            border-top: 2px solid #000
        }

        .bottom-tab>div {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3.23rem
        }

        .bottom-tab>div p {
            color: var(--gray-scale-50, #727272);
            text-align: center;
            font-family: Trip Sans;
            font-size: 2.4rem;
            font-style: normal;
            font-weight: 900;
            line-height: 4.26667rem;
            letter-spacing: .13333rem
        }

        .bottom-tab>div svg {
            width: 3.73333rem;
            height: 3.73333rem
        }

        .bottom-tab>:first-child {
            background-color: #e35c13
        }

        .bottom-tab>:first-child p {
            color: #fff
        }
    }

    .airport-pickup {
        position: relative;
        margin-top: 5rem
    }

    .airport-pickup img {
        position: absolute;
        right: 0;
        z-index: 2;
        transform: translateY(-30%);
        width: 20rem
    }

    .airport-pickup .box-marquee-slide {
        background: #000;
        font-family: Helvetica Neue, Helvetica, Arial, sans-serif;
        font-size: 14px;
        color: #fff;
        margin: 0;
        padding: 0
    }

    .airport-pickup .marqueeslide {
        width: 100%;
        height: 6.25rem
    }

    .airport-pickup .marqueeslide-item {
        text-align: center;
        font-size: 3rem;
        background: #000;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: Trip Sans;
        font-style: normal;
        font-weight: 900;
        line-height: 110%;
        letter-spacing: .03rem;
        flex-shrink: 0;
        white-space: no-wrap
    }

    .airport-pickup .marqueeslide-item img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover
    }

    .airport-pickup .swiper-wrapper {
        transition-timing-function: linear
    }

    @media only screen and (max-width:767px) {

        .airport-pickup,
        .ourMotobikeSwiper::before,
        .ourMotobikeSwiper:after,
        .tourGuideSwiper:after,
        .tourGuideSwiper:before,
        .tourListSwiper:after,
        .tourListSwiper:before,
        .tourToJoinSwiper:after,
        .tourToJoinSwiper:before {
            display: none
        }

        .tourList-title-mb {
            display: flex
        }

        .tourList-swiper-info {
            display: none
        }

        .tourList-slide-info-img-hover-mb {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
            z-index: -1;
            background: rgba(0, 0, 0, .3);
            padding: 3.2rem 4.27rem
        }

        .tourList-slide-info-img-hover-mb-con {
            width: 100%;
            height: 100%;
            overflow-y: auto
        }

        .tourList-slide-info-img-hover-mb .tourList-slide-info-img-hover-mb-sub-con {
            width: 100%;
            height: fit-content;
            background: rgba(255, 255, 255, .9);
            backdrop-filter: blur(5px);
            padding: 4.27rem;
            min-height: 100%
        }

        .info-img-hover-main .info-img-hover-main-destination img,
        .info-img-hover-main .info-img-hover-main-highlight img,
        .tourList-slide-info-img-hover-mb .info-img-hover-bg,
        .tourList-slide-info-img-hover-mb .info-img-hover-header,
        .tourList-slide-info-img-hover-mb .info-img-hover-header+img,
        .tourList-slide-info-img-hover-mb .info-img-hover-sub {
            display: none
        }

        .info-img-hover-main {
            flex-direction: column
        }

        .info-img-hover-main .info-img-hover-main-destination,
        .info-img-hover-main .info-img-hover-main-highlight {
            width: 100%;
            padding-right: 0;
            color: #262626
        }

        .info-img-hover-main .info-img-hover-main-destination div,
        .info-img-hover-main .info-img-hover-main-highlight div {
            font-size: 3.2rem;
            font-weight: 700;
            letter-spacing: .016rem;
            color: inherit;
            border-bottom: 1px solid #000;
            padding-bottom: 2.67rem;
            margin-bottom: 2.67rem
        }

        .info-img-hover-main .info-img-hover-main-destination ol li,
        .info-img-hover-main .info-img-hover-main-highlight span {
            font-size: 3.73333rem;
            font-weight: 400;
            line-height: 150%;
            letter-spacing: .00933rem;
            color: inherit;
            margin-bottom: 2.13rem
        }

        .info-img-hover-main .info-img-hover-main-destination ol {
            max-height: 70rem;
            padding-left: 4.27rem
        }

        .info-img-hover-main .info-img-hover-main-highlight {
            margin-bottom: 4.27rem
        }

        .tour-guide-picture .tour-guide-popup {
            width: calc(100% - 7rem);
            height: calc(100% - 7rem);
            top: 3.5rem;
            left: 3.5rem;
            padding: 3.2rem;
            overflow-y: auto
        }

        .tour-guide-picture .tour-guide-popup .tour-guide-popup-header {
            padding-bottom: 2.13rem;
            margin-bottom: 2.13rem;
            font-size: 3.73333rem;
            letter-spacing: .00933rem
        }

        .tour-guide-picture .tour-guide-popup p {
            font-size: 3.73333rem;
            letter-spacing: .00933rem
        }

        .tourList-category-short-description a {
            height: 11.73333rem
        }

        .tour-info-detail-item {
            margin-bottom: 2.13rem
        }

        .customer-satisfaction-heading {
            padding: 20rem 0 5.6rem
        }

        .customer-satisfaction-heading .section-title {
            color: #fff;
            text-align: center
        }

        .airport-pickup .marqueeslide-item {
            font-size: 4.496rem
        }

        .airport-pickup .marqueeslide {
            height: 10.93333rem
        }

        .airport-pickup img {
            width: 33.6rem;
            height: 25.06667rem
        }

        .bottom-tab a {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 20rem;
            padding: 3.2rem
        }

        .bottom-tab a p {
            font-size: 2.13333rem;
            font-weight: 900;
            line-height: 4.26667rem;
            letter-spacing: .13333rem
        }

        .bottom-tab a svg {
            width: 4.8rem;
            height: 4.8rem
        }

        .about-mte-description-item-p {
            -webkit-text-fill-color: #f1f1f1 !important;
            background: 0 0 !important
        }

        .hover-most-popular .list-detail-most-popular {
            display: flex;
            flex-direction: column;
            padding: 0
        }

        .hover-most-popular ol.list-detail-most-popular {
            padding-left: 5rem;
            list-style-type: demical !important
        }

        .hover-most-popular .title-most-popular {
            text-transform: uppercase
        }

        .faq-list-left,
        .faq-list-right {
            width: 100%
        }
    }

    @media (min-width:768px) {

        .tourListSwiper .swiper-slide:hover .tourList-slide-info-img>img,
        .tourToJoinSwiper .swiper-slide:hover .tourList-slide-info-img>img {
            transform: scale(1.1);
            backdrop-filter: blur(12px)
        }

        .tourListSwiper .swiper-slide {
            display: flex;
            flex-direction: column
        }

        .tour-item-btn>div:hover svg path {
            background: #e35c13;
            stroke: #fff
        }
    }

    .youtube-video-banner {
        width: 100%;
        height: 100%
    }

    .youtube-video-banner iframe {
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0
    }

    .youtube-video,
    .youtube-video-banner>img {
        position: relative
    }

    #video-banner-pc iframe,
    .youtube-video,
    .youtube-video img {
        width: 100%;
        height: 100%
    }

    .youtube-video svg {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        cursor: pointer
    }

    .tour-info-detail-item>span.title-item-list {
        white-space: unset !important
    }

    .about-mte-right>span {
        transition: all .3s
    }

    .about-mte-right>span:hover::after,
    .about-mte-right>span:hover::before {
        display: flex;
        flex-shrink: 0
    }

    .about-mte-right>a:nth-child(2) {
        top: 7%;
        left: 3%
    }

    .about-mte-right>a {
        border: 1px solid #cbcbcb;
        background: #fff;
        padding: .26rem .79rem;
        color: #6a6a6a;
        font-size: .787rem;
        font-weight: 800;
        line-height: 120%;
        letter-spacing: .00394rem;
        display: flex;
        justify-content: center;
        align-items: center;
        width: fit-content;
        text-align: center;
        position: absolute;
        z-index: 11;
        cursor: pointer
    }

    .about-mte-right>a:nth-child(3) {
        top: 1%;
        left: 7%
    }

    .about-mte-right>a:nth-child(4) {
        top: 2%;
        left: 34%
    }

    .about-mte-right>a:nth-child(5) {
        top: 17%;
        left: 5%
    }

    .about-mte-right>a:nth-child(6) {
        top: 44%;
        left: 48%
    }

    .about-mte-right>a:nth-child(7) {
        top: 53%;
        left: 36%
    }

    .about-mte-right>a:nth-child(8) {
        top: 66%;
        left: 21%
    }

    .about-mte-right>a:nth-child(9) {
        bottom: 11%;
        left: 43%
    }

    .about-mte-right>a:nth-child(10) {
        bottom: 8%;
        left: 6%
    }

    .about-mte-right>a:nth-child(11) {
        top: 32%;
        left: 35%
    }

    .about-mte-right>a:hover {
        color: #b1480f !important;
        border: 3px solid #000 !important
    }

    .about-mte-right>a:nth-child(10)::after,
    .about-mte-right>a:nth-child(2)::after,
    .about-mte-right>a:nth-child(3)::after,
    .about-mte-right>a:nth-child(5)::after,
    .about-mte-right>a:nth-child(7)::after,
    .about-mte-right>a:nth-child(8)::after {
        content: "";
        background: url(/wp-content/uploads/2024/01/Arrow_Left_MD.svg);
        width: .75rem;
        height: .75rem;
        background-size: cover;
        margin-left: .26rem;
        display: none
    }

    .about-mte-right>a:nth-child(11)::before,
    .about-mte-right>a:nth-child(4)::before,
    .about-mte-right>a:nth-child(6)::before,
    .about-mte-right>a:nth-child(9)::before {
        content: "";
        rotate: 180deg;
        background: url(/wp-content/uploads/2024/01/Arrow_Left_MD.svg);
        width: .75rem;
        height: .75rem;
        background-size: cover;
        margin-right: .26rem;
        display: none
    }

    .about-mte-right>a:hover::after,
    .about-mte-right>a:hover::before {
        display: flex;
        flex-shrink: 0
    }

    .about-mte-right>span:nth-child(12),
    .about-mte-right>span:nth-child(13) {
        font-size: .787rem;
        line-height: 120%;
        letter-spacing: .00275rem;
        right: 5%;
        background: 0 0 !important;
        border: 0;
        cursor: unset !important;
        pointer-events: none
    }

    .about-mte-right>span:nth-child(12) {
        bottom: 18%;
        color: #828282;
        top: unset !important;
        left: unset !important
    }

    .about-mte-right>span:nth-child(13) {
        color: #828282 !important;
        top: 40%
    }

    #book-success>div,
    .info-img-hover-main .info-img-hover-main-destination div,
    .info-img-hover-main .info-img-hover-main-highlight div,
    .tour-info-detail,
    .tour-info-price,
    .tour-info-title,
    .tourList .tourList-slide-info-img-hover .info-img-hover-header {
        position: relative
    }

    .tourList .tourList-slide-info-img-hover .info-img-hover-header {
        padding-bottom: 1rem;
        border-bottom: 1px solid #c5c5c5
    }

    .tour-info-detail:before,
    .tour-info-price:before,
    .tour-info-title:before,
    .tourList .tourList-slide-info-img-hover .info-img-hover-header:before {
        content: "";
        position: absolute;
        width: 4px;
        height: 4px;
        flex-shrink: 0;
        border-radius: 50%;
        bottom: 0;
        transform: translateY(50%);
        background: #c5c5c5
    }

    .tour-destination-popup:hover {
        opacity: 1;
        visibility: visible
    }

    .tour-destination-popup>p {
        position: relative;
        padding-bottom: .75rem;
        margin-bottom: .75rem;
        border-bottom: 1px solid #262626
    }

    .tour-destination-popup>p:before {
        content: "";
        position: absolute;
        width: 4px;
        height: 4px;
        flex-shrink: 0;
        border-radius: 50%;
        bottom: 0;
        transform: translateY(50%);
        background: #262626
    }

    @media screen and (max-width:767px) {
        .tour-info-detail-item {
            width: 100%
        }

        .tour-info-detail-item>span:last-child {
            font-weight: 700;
            white-space: nowrap !important;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block
        }

        .about-mte-right>a,
        .about-mte-right>span:nth-child(12),
        .about-mte-right>span:nth-child(13) {
            font-size: 2.21813rem;
            padding: .78rem 2.33rem
        }

        .about-mte-right>a:nth-child(10)::after,
        .about-mte-right>a:nth-child(11)::before,
        .about-mte-right>a:nth-child(2)::after,
        .about-mte-right>a:nth-child(3)::after,
        .about-mte-right>a:nth-child(4)::before,
        .about-mte-right>a:nth-child(5)::after,
        .about-mte-right>a:nth-child(6)::before,
        .about-mte-right>a:nth-child(7)::after,
        .about-mte-right>a:nth-child(8)::after,
        .about-mte-right>a:nth-child(9)::before {
            width: 2.75rem;
            height: 2.75rem
        }

        .tour-info-detail:before {
            display: none
        }
    }

    .hover-most-popular {
        width: calc(100% - 4.27rem*2);
        height: calc(100% - 10.9rem*2);
        margin: 4.27rem;
        display: block !important;
        z-index: 11;
        visibility: hidden
    }

    .logo-travel-choice-banner {
        bottom: calc(6.94rem + 1.3125rem + 1rem)
    }

    .tourList-category-left {
        overflow: hidden
    }

    .overlay-blog {
        position: absolute;
        top: 0;
        bottom: 0;
        height: 100%;
        width: 100%;
        left: 0;
        z-index: 10
    }

    .our-motorbikes-title2 {
        position: relative;
        top: .2rem
    }

    .tour-guide-picture .tour-guide-popup .tour-guide-popup-header::before {
        color: #262626 !important
    }

    .tour-guide-year-experience>span:last-child {
        color: #262626;
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: .00313rem
    }

    .tour-guide-year-experience>span:nth-child(3) {
        margin-top: .75rem
    }

    .our-motorbikes-arrow1,
    .our-motorbikes-arrow2 {
        z-index: 0
    }

    .tour-info-thumbs>div {
        flex-shrink: 0
    }

    .banner-search-tour-input-choose {
        list-style-type: none;
        color: #000
    }

    .available-join-time-list-wrapper {
        z-index: 2;
        position: relative
    }

    .tourList-slide-info .tour-info-detail-item span.title-item-list {
        color: #454545 !important
    }

    .tourList-slide-info .tour-item-title {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2
    }

    .amazingDestinationSwiper .swiper-wrapper,
    .tourToJoinSwiper .swiper-wrapper {
        min-height: 5rem;
        align-items: center
    }

    .ppTours .swiper-button-next,
    .ppTours .swiper-button-prev {
        background: #fff;
        border: .8px solid #222
    }

    .info-img-hover-main .info-img-hover-main-destination div::before,
    .info-img-hover-main .info-img-hover-main-highlight div::before {
        content: "";
        width: .25rem;
        height: .25rem;
        background: #fff;
        border-radius: 50%;
        position: absolute;
        left: -.3rem;
        transform: translatey(60%)
    }

    @media screen and (max-width:767px) {

        .info-img-hover-main .info-img-hover-main-destination div::before,
        .info-img-hover-main .info-img-hover-main-highlight div::before {
            content: "";
            width: 1.1rem;
            height: 1.1rem;
            border-radius: 50%;
            background: #000;
            position: absolute;
            left: -.3rem;
            transform: translatey(60%)
        }

        .ppTours .swiper-button-next,
        .ppTours .swiper-button-prev {
            border: .8px solid rgba(0, 0, 0, .5) !important;
            background: rgba(0, 0, 0, .5) !important
        }

        .ppTours .swiper-button-prev {
            border-left: 0 !important
        }

        .ppTours .swiper-button-next {
            border-right: 0 !important
        }

        .ppTours .swiper-button-next svg path,
        .ppTours .swiper-button-prev svg path {
            stroke: #fff !important
        }
    }

    .ppTours .swiper-button-next svg path,
    .ppTours .swiper-button-prev svg path {
        stroke: #000
    }

    .ppTours .swiper-button-next:hover,
    .ppTours .swiper-button-prev:hover {
        border: 0
    }

    .tourList .tour-item-btn>button span {
        color: #fff
    }

    .tourList-category {
        z-index: 5
    }

    .info-img-hover-main .info-img-hover-main-destination div::before,
    .info-img-hover-main .info-img-hover-main-highlight div::before {
        bottom: 0
    }

    .tourGuideSwiper .swiper-wrapper {
        align-items: center
    }

    @media (max-width:767px) {
        .tourGuideSwiper .swiper-slide:last-child {
            border: 0 !important;
            width: 30rem !important;
            align-items: center;
            justify-content: center;
            display: flex
        }

        .tour-info-detail-item>.destinations-content,
        .tourListSwiper .swiper-slide .tour-info-detail-item>span {
            font-weight: 700
        }

        .tourGuideSwiper .swiper-slide {
            width: 82.4rem !important
        }

        .tourGuideSwiper .swiper-slide:last-child>p span {
            width: 40%;
            text-align: center
        }

        .tourGuideSwiper .swiper-slide:last-child>p {
            width: 28rem;
            height: 28rem;
            border-radius: 50%;
            background: #f96515;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 3.7rem;
            color: #fff;
            font-weight: 700;
            line-height: 120%;
            text-transform: uppercase;
            position: relative
        }

        .tourGuideSwiper .swiper-slide:last-child>p::after {
            content: "";
            position: absolute;
            background: url(/wp-content/uploads/2024/01/Vector-1.svg);
            background-size: cover;
            background-repeat: no-repeat;
            width: 50%;
            height: 2.41669rem;
            z-index: 10;
            top: 73%
        }

        .tourList .tour-item-btn>button span {
            display: none
        }

        .tour-guide-year-experience>span:last-child {
            font-size: 3.73333rem
        }

        .ppTours .swiper-button-next,
        .ppTours .swiper-button-prev {
            background: unset;
            border: 1px solid #222
        }

        .banner-search-tour-input-choose {
            font-size: 3.73333rem;
            padding-left: 4.27rem;
            padding-top: 4.27rem
        }

        #video-banner-pc {
            display: block !important;
            pointer-events: none;
            width: 100vw;
            height: 200rem;
            max-width: 100%;
            max-height: 200rem;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-size: cover
        }

        body .faq.box-container .faq-container .faq-item p {
            font-size: 3.2rem
        }

        .footer-sec3>span {
            font-size: 7.56rem
        }

        .tourList-category-short-description .tourList-category-short-description-item {
            display: flex;
            align-items: center
        }
    }

    @media (min-width:768px) {

        .hover-popup-about-us>div:nth-child(2)>li::before,
        .hover-popup-tour>div:first-child>li::before {
            transition: apacity .3s;
            opacity: 0
        }

        .hover-popup-about-us>div:nth-child(2)>li:hover::before,
        .hover-popup-tour>div:first-child>li:hover::before {
            display: flex !important;
            flex-shrink: 0;
            opacity: 1
        }

        .tour-destination-popup ol li {
            min-width: 9rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap
        }

        .tour-destination-popup ol li::before {
            content: counter(li)". ";
            counter-increment: li
        }

        .tour-destination-popup ol {
            gap: 1rem;
            counter-reset: li
        }

        #video-banner-pc {
            display: block !important;
            pointer-events: none;
            width: 100vw;
            height: 56.25vw;
            max-width: 100%;
            max-height: 177.78vh;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-size: cover
        }
    }

    #book-success {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 100vw;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        background-color: rgba(0, 0, 0, .5);
        transition: all .5s
    }

    #book-success>div img.last-child {
        position: absolute;
        top: 5%;
        right: 3%;
        cursor: pointer
    }

    @media screen and (min-width:768px) and (max-width:1023px) {

        .available-join .available-join-section-des p,
        .banner-button-search-tour,
        .banner-search-tour-input-label,
        .banner-search-tour-input-title span,
        .best-vietname-mb li,
        .best-vietname-mb p,
        .content-faq,
        .customize-your-tour-text p,
        .faq-item span,
        .maybe-ydk-item .maybeYdk-title,
        .maybeYdkSwiper .swiper-slide .maybeYdk-title,
        .our-motobike-slide-right ul,
        .tour-guide-header p:not(.section-title),
        .tour-info-description.pc>p,
        .why-we-are-item-title {
            font-size: 1.3rem !important
        }

        .banner-search-tour-input-choose li,
        .tourList-category-short-description .percent,
        .tourList-category-short-description .year,
        .tourList-category-short-description-item span,
        .tourList-category-short-description>div p,
        .why-we-are button,
        .why-we-are-item-description {
            font-size: 1.2rem !important
        }

        .tourList .tour-item-btn>button {
            font-size: 1rem !important
        }

        .why-we-are-item-title {
            height: 45px
        }

        .why-we-are button {
            width: 10.6875rem !important;
            height: 3.75rem !important
        }

        .about-mte-description-item p,
        .tourListSwiper .swiper-slide .tour-info-detail-item>span {
            font-size: 1.25rem !important
        }

        .contact-btn svg,
        .detail-btn svg {
            display: none
        }

        .our-motorbikes-arrow2 {
            top: unset !important;
            bottom: .75rem
        }

        .about-mte-right>a,
        .about-mte-right>span:nth-child(12),
        .about-mte-right>span:nth-child(13) {
            font-size: 1rem
        }
    }

    .best-vietname-mb ul {
        padding-inline-start: 40px;
        margin: unset;
        font-size: .875rem
    }

    @media screen and (max-width:767px) {
        .popularTours .tour-info-detail-item>span:nth-last-child(2) {
            color: #f1f1f1 !important
        }

        .best-vietname-mb ul {
            font-size: 3.73333rem !important;
            padding-inline-start: 20px !important
        }

        .best-vietname-mb .best-content {
            font-size: 3.73333rem;
            color: #454545
        }
    }

    .best-vietname-mb ul ul {
        list-style-type: circle
    }

    .btn-global.notavailable {
        background: #ff0000cf;
    }

    .btn-global.notavailable:hover {
        background: #ff0000cf;
    }
</style>
<main>
    <?php
    if ($code === "0") {
    ?>
        <div id="book-success">
            <div>
                <img src="/wp-content/uploads/2024/02/POPUP-Booking-successful.svg" alt="success">
                <img class='last-child' src="/wp-content/uploads/2024/02/MENU.svg" alt="close">
            </div>
        </div>
    <?php }  ?>
    <h1 class="hidden-h1">
        Motorbike Tour Expert - Best Vietnam Motorcycle Tour
    </h1>
    <?php
    $banner = get_field('banner');
    $videoPc = isset($banner['video_pc']) ? $banner['video_pc'] : "";
    $videoMobile = isset($banner['video_mobile']) ? $banner['video_mobile'] : "";
    $imageVideo = $isMob ? $banner['image_video_mobile'] : $banner['image_video'];
    $video_intro = get_field('video_intro');

    ?>
    <div class="homepage-banner banner-trigger">
        <div class="swiper homepageBannerSwiper" id="id-homepage-banner">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div id="video-banner-pc" class="youtube-video-banner" video-id-pc="<?php echo $videoPc; ?>"
                        video-id-mobile="<?php echo $videoMobile; ?>">
                        <img class="background-video nolazy"
                            src="<?php echo htmlspecialchars($imageVideo, ENT_QUOTES, 'UTF-8'); ?>" alt="background" />
                    </div>

                </div>
                <?php

                foreach ($banner['banner_slider'] as $banners) {
                    $imageNomal = isset($banners['image']) ? $banners['image'] : "";
                    $imageMax = isset($banners['image_max_768']) ? $banners['image_max_768'] : "";
                    $imageMin = isset($banners['image_min_768']) ? $banners['image_min_768'] : "";

                ?>

                    <div class="swiper-slide">
                        <a href="<?php echo $banners['link'] ?>">
                            <picture>
                                <source media="(min-width: 768px)" srcset="<?php echo $imageMin; ?>">
                                <source media="(max-width: 767px)" srcset="<?php echo $imageMax; ?>">
                                <img src="<?php echo $imageMin; ?>" alt="banner">
                            </picture>
                        </a>
                    </div>
                <?php } ?>
            </div>
            <div class="swiper-button-next">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="1.6" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-button-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="white" stroke-width="1.6" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
        </div>
        <div class="top-banner">
            <div class="swiper topheader">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">1ST RANKED ON TRIPADVISOR</div>
                    <div class="swiper-slide">1ST RANKED ON TRIPADVISOR</div>
                    <div class="swiper-slide">1ST RANKED ON TRIPADVISOR</div>
                    <div class="swiper-slide">1ST RANKED ON TRIPADVISOR</div>
                    <div class="swiper-slide">1ST RANKED ON TRIPADVISOR</div>
                </div>
            </div>
        </div>

        <div class="logo-travel-choice-banner">
            <img src="/wp-content/uploads/2024/08/Group-1000004091.png" alt="image" />
        </div>

        <div class="banner-search-tour">
            <div class="banner-search-tour-input our-tour">
                <div class="banner-search-tour-input-title">
                    <img src="/wp-content/uploads/2024/01/Component-148.svg" alt='icon' />
                    <img class="img-hover" src="/wp-content/uploads/2024/05/bikeicon.svg" alt='icon' />
                    <span> Our Tours </span>
                </div>
                <div class="banner-search-tour-input-label">
                    <span>Choose Our Tour</span>
                    <input type="hidden" name="our_tourhome" />
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                        <path
                            d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z"
                            fill="#C5C5C5" />
                    </svg>
                </div>
                <ul class="banner-search-tour-input-choose">
                    <?php foreach (get_list_our_tour() as $our_tour) :
                        $our_tour_id = $our_tour->term_id;
                        $our_tour_title = $our_tour->name;
                    ?>
                        <li value-data="<?php echo $name; ?>">
                            <?php echo $our_tour_title; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="banner-search-tour-input start">
                <div class="banner-search-tour-input-title">
                    <img src="/wp-content/uploads/2024/01/Component-148.svg" alt='icon'>
                    <img class="img-hover" src="/wp-content/uploads/2024/05/bikeicon.svg" alt='icon'>
                    <span> Start City </span>
                </div>
                <div class="banner-search-tour-input-label">
                    <?php
                    $terms = get_terms(array('taxonomy' => 'real_location', 'hide_empty' => false));
                    ?>
                    <span>Choose start city</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                        <path
                            d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z"
                            fill="#C5C5C5" />
                    </svg>
                </div>
                <ul class="banner-search-tour-input-choose">
                    <?php
                    foreach ($terms as $cat) {
                    ?>
                        <li><?= $cat->name ?></li>
                    <?php } ?>
                </ul>
            </div>
            <div class="banner-search-tour-input number-day">
                <div class="banner-search-tour-input-title">
                    <img src="/wp-content/uploads/2024/01/Group-23.svg" alt='icon'>
                    <img class="img-hover" src="/wp-content/uploads/2024/05/bikeicon.svg" alt='icon'>
                    <span> Number of Days </span>
                </div>
                <div class="banner-search-tour-input-label">
                    <?php
                    $terms = get_terms(array('taxonomy' => 'number-day', 'hide_empty' => false));
                    ?>
                    <span>Number of days</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                        <path
                            d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z"
                            fill="#C5C5C5" />
                    </svg>
                </div>
                <ul class="banner-search-tour-input-choose">
                    <?php
                    foreach ($terms as $cat) {
                    ?>
                        <li><?= $cat->name ?></li>
                    <?php } ?>
                </ul>
            </div>
            <div class="banner-search-tour-input level">
                <div class="banner-search-tour-input-title">
                    <img src="/wp-content/uploads/2024/01/Group-24.svg" alt='icon' />
                    <img class="img-hover" src="/wp-content/uploads/2024/05/bikeicon.svg" alt='icon' />
                    <span> Tours Level </span>
                </div>
                <div class="banner-search-tour-input-label">
                    <span>Tour level</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                        <path
                            d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z"
                            fill="#C5C5C5" />
                    </svg>
                </div>
                <ul class="banner-search-tour-input-choose">
                    <?php
                    $terms = get_terms(array('taxonomy' => 'tour_level', 'hide_empty' => false));
                    foreach ($terms as $cat) {
                    ?>
                        <li><?= $cat->name ?></li>
                    <?php } ?>
                </ul>
            </div>
            <button class="banner-button-search-tour" id="button-search-banner-tour">
                SEARCH TOUR
            </button>
        </div>

    </div>
    <div class="why-we-are">
        <div class="box-container">
            <p class="why-we-are-title section-title">
                <?php echo (get_field('title_why')); ?>
            </p>
            <div class="why-we-are-list">
                <?php
                $rows = get_field('content');
                if ($rows) {
                    foreach ($rows as $row) {
                        $image = $row['image'];
                        $item_link = $row['link'] ?? null;
                        $item_url = is_array($item_link) ? ($item_link['url'] ?? '') : '';
                        $item_target = is_array($item_link) && !empty($item_link['target']) ? $item_link['target'] : '_self';
                ?>
                        <<?php echo !empty($item_url) ? 'a' : 'div'; ?> class="why-we-are-item"
                            <?php if (!empty($item_url)) : ?> href="<?php echo esc_url($item_url); ?>"
                            target="<?php echo esc_attr($item_target); ?>" <?php endif; ?>>
                            <p class="why-we-are-item-title"><?php echo $row['title']; ?></p>
                            <img class="why-we-are-item-img" src="<?php echo esc_url($image); ?>"
                                alt="<?php echo esc_attr($image); ?>" />
                            <div class="why-we-are-item-line"></div>
                            <p class="why-we-are-item-description">
                                <?php echo $row['description']; ?>
                            </p>
                        </<?php echo !empty($item_url) ? 'a' : 'div'; ?>>
                <?php }
                } ?>
            </div>
            <button>
                <a href="/motorbike-tours-vietnam" rel="nofollow">VIEW ALL
                    TOURS</a>
            </button>
        </div>
    </div>
    <div class="about-mte">
        <div class="about-mte-overlay"></div>
        <div class="about-mte-expert box-container">
            <div>
                <div class="about-mte-left">
                    <div class="about-mte-heading">
                        <h2 class="about-mte-title section-title">
                            ABOUT VIETNAM MOTORBIKE TOUR EXPERT
                        </h2>
                        <div class="about-mte-btn">
                            <!--<button class="about-button-primary btn-global book-tour"> Book now </button> -->
                            <button class="about-button-primary btn-global">
                                <a href="/motorbike-tours-vietnam" rel="nofollow">Our Tours</a>
                            </button>
                            <button class="about-button-secondary btn-global">
                                <a href="/vietnam-motorbike-tour-expert" rel="nofollow">
                                    Read more
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17"
                                        fill="none">
                                        <path d="M3.33333 8.5H12.6667M12.6667 8.5L8.66667 4.5M12.6667 8.5L8.66667 12.5"
                                            stroke="white" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </a>
                            </button>
                        </div>
                    </div>
                    <div class="about-mte-vid">
                        <div class="youtube-video" data-video-id="<?php echo $video_intro; ?>"
                            data-src="https://www.youtube.com/embed/<?php echo $video_intro; ?>?autoplay=1&loop=1&playlist=<?php echo $video_intro; ?>">
                            <img loading="lazy"
                                src="https://i.ytimg.com/vi/<?php echo $video_intro; ?>/maxresdefault.jpg"
                                alt="Video Thumbnail">
                            <svg xmlns="http://www.w3.org/2000/svg" width="61" height="43" viewBox="0 0 61 43"
                                fill="none">
                                <rect x="19.4062" y="11.2148" width="21.5991" height="21.5991" fill="white" />
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M50.844 42.4282H9.69809C4.42 42.4282 0.101562 38.0925 0.101562 32.7932V10.3352C0.101562 5.03594 4.42 0.700195 9.69809 0.700195H50.844C56.1221 0.700195 60.4405 5.03594 60.4405 10.3352V32.7932C60.4405 38.0925 56.1221 42.4282 50.844 42.4282ZM23.388 13.3537V31.1748L38.9864 22.1146L23.388 13.3537Z"
                                    fill="#E43535" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="about-mte-right">
                    <img alt="map" src="/wp-content/uploads/2024/05/Property-1Group-1000004112.svg" />
                    <a rel="nofollow" href="/amazing-destination/sapa-motorbike-tours-and-more/">SaPa</a>
                    <a rel="nofollow" href="/amazing-destination/why-ha-giang-loop-tour-is-a-must-do/">Ha Giang</a>
                    <a rel="nofollow" href="/amazing-destination/cao-bang-motorbike-northeast-vietnam/">Cao Bang</a>
                    <a rel="nofollow" href="/amazing-destination/hanoi-motorbike-ride/">Ha Noi Capital</a>
                    <a rel="nofollow" href="/amazing-destination/hue-ancient-capital-of-vietnam/">Hue</a>
                    <a rel="nofollow" href="/amazing-destination/hoi-an-vietnam/">Hoi An</a>
                    <a rel="nofollow"
                        href="/amazing-destination/central-highlands-vietnam-offroad-motorcycle-ride-vietnam/">Central
                        Highland <br> (Tay Nguyen)</a>
                    <a rel="nofollow"
                        href="/amazing-destination/the-ho-chi-minh-trail-motorbike-ride-from-north-to-south-vietnam/">Ho
                        Chi Minh City</a>
                    <a rel="nofollow"
                        href="/amazing-destination/mekong-delta-south-vietnam-peaceful-land-with-rich-history-culture/">Mekong
                        Delta</a>
                    <a rel="nofollow"
                        href="/amazing-destination/the-ho-chi-minh-trail-motorbike-ride-from-north-to-south-vietnam/">Ho
                        Chi Minh trail</a>
                    <span>Hoang Sa islands <br> (Vietnam)</span>
                    <span>Truong Sa islands <br> (Vietnam)</span>
                </div>
                <?php
                // check is mobile
                //                 $isMob = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "mobile"));
                // 				var_dump($isMob);
                if ($isMob == true) : ?>
                    <div class="about-mte-vid-mobile">
                        <div class="youtube-video" data-video-id="<?php echo $video_intro; ?>"
                            data-src="https://www.youtube.com/embed/<?php echo $video_intro; ?>?autoplay=1&loop=1&playlist=<?php echo $video_intro; ?>">
                            <img loading="lazy" src="https://i.ytimg.com/vi/<?php echo $video_intro; ?>/sddefault.jpg"
                                alt="Video Thumbnail">
                            <svg xmlns="http://www.w3.org/2000/svg" width="61" height="43" viewBox="0 0 61 43" fill="none">
                                <rect x="19.4062" y="11.2148" width="21.5991" height="21.5991" fill="white" />
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M50.844 42.4282H9.69809C4.42 42.4282 0.101562 38.0925 0.101562 32.7932V10.3352C0.101562 5.03594 4.42 0.700195 9.69809 0.700195H50.844C56.1221 0.700195 60.4405 5.03594 60.4405 10.3352V32.7932C60.4405 38.0925 56.1221 42.4282 50.844 42.4282ZM23.388 13.3537V31.1748L38.9864 22.1146L23.388 13.3537Z"
                                    fill="#E43535" />
                            </svg>
                        </div>
                    </div>
                <?php
                // end check mobile
                endif;
                ?>
            </div>
            <div class="about-mte-description">
                <div class="overlay-about-mte"></div>
                <div class="about-mte-description-wrapper">
                    <div class="about-mte-description-item">
                        <p>
                            <?php echo get_field('des_1'); ?>
                        </p>
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="6" viewBox="0 0 32 6" fill="none">
                            <path d="M32 3L27 0.113249V5.88675L32 3ZM0 3.5H27.5V2.5H0V3.5Z" fill="white" />
                        </svg>
                    </div>
                    <div class="about-mte-description-item">
                        <p>
                            <?php echo get_field('des_2'); ?>.
                        </p>
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="6" viewBox="0 0 32 6" fill="none">
                            <path d="M32 3L27 0.113249V5.88675L32 3ZM0 3.5H27.5V2.5H0V3.5Z" fill="white" />
                        </svg>
                    </div>
                    <div class="about-mte-description-item">
                        <p>
                            <?php echo get_field('des_3'); ?>
                        </p>
                    </div>
                </div>
                <svg class="about-mte-description-button-mb" xmlns="http://www.w3.org/2000/svg" width="24" height="25"
                    viewBox="0 0 24 25" fill="none">
                    <rect width="24" height="24" transform="translate(0 0.621094)" fill="white" />
                    <path d="M19 9.62109L12 16.6211L5 9.62109" stroke="#262626" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
        </div>
    </div>
    <div class="about-mte-btn-mb">
        <!-- 				<button class="btn-global">
					<a href="https://motorbiketourexpert.com/motorbike-tours-vietnam/" target="_blank">Our Tours</a>
				</button> -->
        <button class="btn-global">
            <a href="/vietnam-motorbike-tour-expert">
                Read more
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                    <path d="M4.66699 10.6211H16.3337M16.3337 10.6211L11.3337 5.62109M16.3337 10.6211L11.3337 15.6211"
                        stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </button>
    </div>
    <div class="most-popular-tour">
        <div class="swiper aboutTextInfinite">
            <div class="swiper-wrapper">
                <div class="swiper-slide">THE MOST POPULAR TOURS *</div>
                <div class="swiper-slide">THE MOST POPULAR TOURS *</div>
                <div class="swiper-slide">THE MOST POPULAR TOURS *</div>
                <div class="swiper-slide">THE MOST POPULAR TOURS *</div>
            </div>
        </div>
        <div class="ppTours box-container">
            <div class="swiper popularTours">
                <div class="swiper-wrapper">
                    <?php echo do_shortcode("[popular_tour]"); ?>

                </div>
                <div class="swiper-pagination"></div>
            </div>
            <div class="swiper-button-next">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="1.6" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-button-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="white" stroke-width="1.6" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>

            <a href="/motorbike-tours-vietnam" class="view-all">
                <span>View All</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="57" height="12" viewBox="0 0 57 12" fill="none">
                    <path d="M55.9209 6L50.9209 1M55.9209 6L50.9209 11M55.9209 6H1.07812" stroke="#262626"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
            <img class="ppTour-tripad-logo" src="/wp-content/uploads/2024/01/Frame-1000005033.webp" alt="logo" />
        </div>
    </div>
    <div class="tourList">
        <?php
        // check is mobile
        if ($isMob == true) : ?>
            <div class="tourList-title-mb section-title box-container">
                OUR TOUR LEVELS
            </div>
            <div class="tourList-filter-category box-container">
                <div class="tourList-filter-category-wrapper">
                    <button class="tourList-filter-category-item btn-global"
                        style="background: rgb(34, 34, 34); color: rgb(255, 255, 255)">
                        CHALLENGE
                    </button>
                    <button class="tourList-filter-category-item btn-global">
                        AVERAGE
                    </button>
                    <button class="tourList-filter-category-item btn-global">CHILL</button>
                </div>
            </div>
        <?php
        // end check mobile
        endif;
        ?>
        <div class="tourList-category" style="display: flex">
            <div class="tourList-category-left">
                <p class="tourList-category-title section-title">
                    Challenging Level Tours
                </p>
                <div class="tourList-category-left-container">
                    <img class="arrow-down" src="/wp-content/uploads/2023/11/arrowdown.svg" alt="" />
                    <div class="tourList-category-short-description">
                        <?php
                        $taxonomy_slug = 'challenging';
                        $term = get_term_by('slug', $taxonomy_slug, 'tour_level');
                        if ($term) {
                            $term_description = $term->description;
                            $skill_levels = get_field('skill_levels', 'tour_level_' . $term->term_id);
                            $level = get_field('level', 'tour_level_' . $term->term_id);
                        }

                        ?>
                        <div>
                            <p>
                                <?php echo $term_description; ?>
                            </p>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img alt="icon" src="/wp-content/uploads/2023/11/freedomicon.svg" />
                                    <span> Riding skill levels: </span>
                                </div>
                                <span class="year"><?php echo $skill_levels; ?> </span>
                            </div>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img alt="icon" src="/wp-content/uploads/2023/11/ROAD.svg" />
                                    <span> Offroad: </span>
                                </div>
                                <span><?php echo $level; ?></span>
                            </div>
                        </div>
                        <!--             <a class="btn-global" href="<?php echo get_term_link($term); ?>" > View all </a> -->
                        <a class="btn-global" rel="nofollow"
                            href="/motorbike-tours-vietnam?level=Challenging Level Tours"> View all </a>

                    </div>
                </div>
            </div>
            <div class="swiper tourListSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-9d9c2738fd7f4eb4" aria-live="polite">

                    <?php
                    $chill_tours = get_field('challenging_level');
                    if ($chill_tours) {
                        foreach ($chill_tours as $chill_tour) {
                    ?>
                            <div class="swiper-slide">
                                <div class="tourList-slide-info">
                                    <div class="tourList-slide-info-img">
                                        <a href="<?php echo get_permalink($chill_tour->ID); ?>">
                                            <?php
                                            $thumbnail_id = get_post_thumbnail_id($chill_tour->ID);
                                            $alt_text = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
                                            ?>
                                            <img src="<?php echo get_the_post_thumbnail_url($chill_tour->ID); ?>" width="768"
                                                height="405" class="" alt="<?php echo $alt_text; ?>" decoding="async"
                                                data-sizes="(max-width: 768px) 100vw, 768px" />
                                        </a>
                                    </div>
                                    <?php
                                    $tour_price = get_field('tour_price', $chill_tour->ID);
                                    ?>
                                    <div class="tour-item-price">
                                        From
                                        <span>
                                            $<?php echo $tour_price ? $tour_price : '1000'; ?>
                                            USD
                                        </span>
                                    </div>

                                    <p class="tour-item-title">
                                        <a href="<?php echo get_permalink($chill_tour->ID); ?>">
                                            <?php echo get_the_title($chill_tour->ID); ?> </a>
                                    </p>
                                    <div class="tour-info-list">
                                        <div class="tour-info-detail-item">
                                            <img src="/wp-content/uploads/2023/12/Group-1.svg" alt="icon" />
                                            <span>Duration:&nbsp; </span>
                                            <span class="title-item-list">
                                                <?php $duration = get_field('duration', $chill_tour->ID);
                                                if ($duration) {
                                                    echo esc_html($duration);
                                                }
                                                ?>
                                            </span>
                                        </div>
                                        <div class="tour-info-detail-item">
                                            <img alt="icon" src="/wp-content/uploads/2023/12/Component-147.svg" />
                                            <span> Destinations:&nbsp; </span>
                                            <span class="title-item-list">
                                                <?php echo esc_html(get_field('short_destination', $chill_tour->ID)); ?>
                                            </span>
                                        </div>
                                        <div class="tour-info-detail-item">
                                            <img alt="icon" src="/wp-content/uploads/2023/12/ROAD.svg" />
                                            <span> Tour Level:&nbsp; </span>
                                            <?php
                                            $terms = get_the_terms($chill_tour->ID, 'tour_level');
                                            if ($terms) {
                                                $term = array_shift($terms); //get ra term đầu tiền nếu tour có nhiều danh mục tour level
                                            ?>
                                                <span class="title-item-list"><?php echo $term->name; ?></span>
                                            <?php } else { ?>
                                                <span class="title-item-list">Chill Level Tours</span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="tourList-slide-info-img-hover-mb">
                                        <div class="tourList-slide-info-img-hover-mb-con">
                                            <div class="tourList-slide-info-img-hover-mb-sub-con">
                                                <div class="info-img-hover-main">
                                                    <div class="info-img-hover-main-highlight">
                                                        <div>HIGHLIGHT</div>
                                                        <?php
                                                        $highlights = get_field('highlight', $chill_tour->ID);
                                                        if ($highlights) {
                                                            foreach ($highlights as $tour) {
                                                        ?>
                                                                <p>
                                                                    <?php echo ($tour['content']); ?>
                                                                </p>
                                                            <?php }
                                                        } else { ?>
                                                            <p>- Off the beaten track</p>
                                                            <p>- Motobike tour with local driver</p>
                                                            <p>- Meeting more friend long life</p>
                                                            <p>- Try Vietnam cuisine</p>
                                                            <p>- Meditation/ swimming on waterfall</p>
                                                            <p>- Family Dinner and more</p>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="info-img-hover-main-destination">
                                                        <div>DESTINATIONS:</div>
                                                        <ol>
                                                            <?php
                                                            $rows = get_field('destination', $chill_tour->ID);
                                                            if ($rows) {
                                                                foreach ($rows as $row) { ?>
                                                                    <li><?php echo ($row['title']); ?></li>
                                                            <?php   }
                                                            } ?>
                                                        </ol>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tour-item-btn">
                                    <button class="book-tour-btn-g book-tour-by-item"
                                        data-slug="<?php echo $chill_tour->ID; ?>">
                                        BOOK NOW &nbsp; <span>+</span>
                                    </button>
                                    <button class="btn-global">
                                        <a rel="nofollow" href="<?php echo get_permalink($chill_tour->ID); ?>">
                                            Details &nbsp;
                                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16"
                                                fill="none">
                                                <path d="M4.08398 8H13.4173M13.4173 8L9.41732 4M13.4173 8L9.41732 12"
                                                    stroke="white" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </a>
                                    </button>
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                                            fill="none">
                                            <path
                                                d="M3.63845 12.5565C5.19545 14.1044 7.91084 16.2499 11.0002 16.2499C14.0895 16.2499 16.8043 14.1044 18.3614 12.5565C18.772 12.1482 18.978 11.9434 19.1088 11.5426C19.202 11.2566 19.202 10.7434 19.1088 10.4574C18.978 10.0566 18.772 9.85174 18.3613 9.44347C16.8043 7.89557 14.0895 5.75 11.0002 5.75C7.91084 5.75 5.19545 7.89557 3.63845 9.44347C3.2275 9.85202 3.022 10.0564 2.8912 10.4574C2.79791 10.7434 2.79791 11.2566 2.8912 11.5426C3.022 11.9436 3.22749 12.1479 3.63845 12.5565Z"
                                                stroke="#262626" stroke-width="1.75" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path
                                                d="M9.25 11C9.25 11.9665 10.0335 12.75 11 12.75C11.9665 12.75 12.75 11.9665 12.75 11C12.75 10.0335 11.9665 9.25 11 9.25C10.0335 9.25 9.25 10.0335 9.25 11Z"
                                                stroke="#262626" stroke-width="1.75" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                        wp_reset_postdata();
                    }
                    ?>
                </div>
                <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide"
                    aria-controls="swiper-wrapper-9d9c2738fd7f4eb4" aria-disabled="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button"
                    aria-label="Previous slide" aria-controls="swiper-wrapper-9d9c2738fd7f4eb4" aria-disabled="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                    </svg>
                </div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>
            <div class="tourList-swiper-info">
                <div class="tourList-swiper-info">
                    <?php
                    $chill_tours = get_field('challenging_level');
                    if ($chill_tours) {
                        foreach ($chill_tours as $chill_tour) {
                    ?>
                            <div class="tourList-slide-info-img-hover"
                                style="background: linear-gradient(180deg,rgba(0,0,0,0.7) 0%,rgba(0,0,0,0.70) 100%), url(<?php echo get_the_post_thumbnail_url($chill_tour->ID); ?>); background-position: center; background-size: cover; background-repeat: no-repeat;">
                                <div class="info-img-hover-header">
                                    <p class="info-img-hover-header-title">
                                        <?php echo get_the_title($chill_tour->ID); ?>
                                    </p>
                                    <div class="info-img-hover-header-price">
                                        <?php $tour_price = get_field('tour_price', $chill_tour->ID); ?>
                                        <span>From</span>
                                        <span>$<?php echo $tour_price ? $tour_price : '1000'; ?> USD</span>
                                    </div>
                                </div>
                                <div class="info-img-hover-sub">
                                    <div class="info-img-hover-sub-item">
                                        <img src="/wp-content/uploads/2024/05/Group-12.svg" alt="icon">
                                        <span>Duration:&nbsp;</span>
                                        <span class="title-item-list"> <?php if (get_field('duration', $chill_tour->ID)) {
                                                                            echo esc_html(get_field('duration', $chill_tour->ID));
                                                                        } ?> </span>
                                    </div>
                                    <div class="info-img-hover-sub-item">
                                        <img src="/wp-content/uploads/2024/05/ROAD-1.svg" alt="icon">
                                        <span> Tour Level:&nbsp; </span>
                                        <?php
                                        $terms = get_the_terms($chill_tour->ID, 'tour_level');
                                        if ($terms) {
                                            $term = array_shift($terms); //get ra term đầu tiền nếu tour có nhiều danh mục tour level
                                        ?>
                                            <span class="title-item-list"><?php echo $term->name; ?></span>
                                        <?php } else { ?>
                                            <span class="title-item-list">Chill Level Tours</span>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="info-img-hover-main">
                                    <div class="info-img-hover-main-highlight">
                                        <div>HIGHLIGHT</div>
                                        <?php
                                        $highlights = get_field('highlight', $chill_tour->ID);
                                        if ($highlights) {
                                            foreach ($highlights as $tour) {
                                        ?>
                                                <p>
                                                    <?php echo ($tour['content']); ?>
                                                </p>
                                            <?php }
                                        } else { ?>
                                            <p>- Off the beaten track</p>
                                            <p>- Motobike tour with local driver</p>
                                            <p>- Meeting more friend long life</p>
                                            <p>- Try Vietnam cuisine</p>
                                            <p>- Meditation/ swimming on waterfall</p>
                                            <p>- Family Dinner and more</p>
                                        <?php } ?>
                                    </div>
                                    <div class="info-img-hover-main-destination">
                                        <div>DESTINATIONS:</div>
                                        <ol>
                                            <?php
                                            $rows = get_field('destination', $chill_tour->ID);
                                            if ($rows) {
                                                foreach ($rows as $row) { ?>
                                                    <li><?php echo ($row['title']); ?></li>
                                            <?php   }
                                            } ?>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="tourList-category">
            <div class="tourList-category-left">
                <p class="tourList-category-title section-title">
                    MODERATE LEVEL TOURS
                </p>
                <div class="tourList-category-left-container">
                    <img class="arrow-down" src="/wp-content/uploads/2023/11/arrowdown.svg" alt="icon" />
                    <div class="tourList-category-short-description">
                        <?php
                        $taxonomy_slug = 'average';
                        $term = get_term_by('slug', $taxonomy_slug, 'tour_level');
                        if ($term) {
                            $term_description = $term->description;
                            $skill_levels = get_field('skill_levels', 'tour_level_' . $term->term_id);
                            $level = get_field('level', 'tour_level_' . $term->term_id);
                        }
                        ?>
                        <div>
                            <p>
                                <?php echo $term_description; ?>
                            </p>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img alt="icon" src="/wp-content/uploads/2023/11/freedomicon.svg" />
                                    <span> Riding skill levels: </span>
                                </div>
                                <span class="year"><?php echo $skill_levels; ?> </span>
                            </div>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img alt="icon" src="/wp-content/uploads/2023/11/ROAD.svg" />
                                    <span> Offroad: </span>
                                </div>
                                <span><?php echo $level; ?></span>
                            </div>
                        </div>
                        <!--             <a class="btn-global" href="<?php echo get_term_link($term); ?>" target="_blank"> View all </a> -->
                        <a class="btn-global" rel="nofollow" href="/motorbike-tours-vietnam?level=Moderate Level Tours">
                            View all </a>
                    </div>
                </div>
            </div>
            <div class="swiper tourListSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-9d9c2738fd7f4eb4" aria-live="polite">
                    <?php
                    $chill_tours = get_field('moderate_level');
                    if ($chill_tours) {
                        foreach ($chill_tours as $chill_tour) {
                    ?>
                            <div class="swiper-slide">
                                <div class="tourList-slide-info">
                                    <div class="tourList-slide-info-img">
                                        <a href="<?php echo get_permalink($chill_tour->ID); ?>">
                                            <?php
                                            $thumbnail_id = get_post_thumbnail_id($chill_tour->ID);
                                            $alt_text = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
                                            ?>
                                            <img src="<?php echo get_the_post_thumbnail_url($chill_tour->ID); ?>" width="768"
                                                height="405" class="" alt="<?php echo $alt_text; ?>" decoding="async"
                                                data-sizes="(max-width: 768px) 100vw, 768px" />
                                        </a>
                                    </div>
                                    <?php
                                    $tour_price = get_field('tour_price', $chill_tour->ID);
                                    ?>
                                    <div class="tour-item-price">
                                        From
                                        <span>
                                            $<?php echo $tour_price ? $tour_price : '1000'; ?>
                                            USD
                                        </span>
                                    </div>

                                    <p class="tour-item-title">
                                        <a href="<?php echo get_permalink($chill_tour->ID); ?>">
                                            <?php echo get_the_title($chill_tour->ID); ?> </a>
                                    </p>
                                    <div class="tour-info-list">
                                        <div class="tour-info-detail-item">
                                            <img src="/wp-content/uploads/2023/12/Group-1.svg" alt="icon" />
                                            <span>Duration:&nbsp; </span>
                                            <span class="title-item-list">
                                                <?php $duration = get_field('duration', $chill_tour->ID);
                                                if ($duration) {
                                                    echo esc_html($duration);
                                                }
                                                ?>
                                            </span>
                                        </div>
                                        <div class="tour-info-detail-item">
                                            <img alt="icon" src="/wp-content/uploads/2023/12/Component-147.svg" />
                                            <span> Destinations:&nbsp; </span>
                                            <span class="title-item-list">
                                                <?php echo esc_html(get_field('short_destination', $chill_tour->ID)); ?>
                                            </span>
                                        </div>
                                        <div class="tour-info-detail-item">
                                            <img alt="icon" src="/wp-content/uploads/2023/12/ROAD.svg" />
                                            <span> Tour Level:&nbsp; </span>
                                            <?php
                                            $terms = get_the_terms($chill_tour->ID, 'tour_level');
                                            if ($terms) {
                                                $term = array_shift($terms); //get ra term đầu tiền nếu tour có nhiều danh mục tour level
                                            ?>
                                                <span class="title-item-list"><?php echo $term->name; ?></span>
                                            <?php } else { ?>
                                                <span class="title-item-list">Chill Level Tours</span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="tourList-slide-info-img-hover-mb">
                                        <div class="tourList-slide-info-img-hover-mb-con">
                                            <div class="tourList-slide-info-img-hover-mb-sub-con">
                                                <div class="info-img-hover-main">
                                                    <div class="info-img-hover-main-highlight">
                                                        <div>HIGHLIGHT</div>
                                                        <?php
                                                        $highlights = get_field('highlight', $chill_tour->ID);
                                                        if ($highlights) {
                                                            foreach ($highlights as $tour) {
                                                        ?>
                                                                <p>
                                                                    <?php echo ($tour['content']); ?>
                                                                </p>
                                                            <?php }
                                                        } else { ?>
                                                            <p>- Off the beaten track</p>
                                                            <p>- Motobike tour with local driver</p>
                                                            <p>- Meeting more friend long life</p>
                                                            <p>- Try Vietnam cuisine</p>
                                                            <p>- Meditation/ swimming on waterfall</p>
                                                            <p>- Family Dinner and more</p>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="info-img-hover-main-destination">
                                                        <div>DESTINATIONS:</div>
                                                        <ol>
                                                            <?php
                                                            $rows = get_field('destination', $chill_tour->ID);
                                                            if ($rows) {
                                                                foreach ($rows as $row) { ?>
                                                                    <li><?php echo ($row['title']); ?></li>
                                                            <?php   }
                                                            } ?>
                                                        </ol>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tour-item-btn">
                                    <button class="book-tour-btn-g book-tour-by-item"
                                        data-slug="<?php echo $chill_tour->ID; ?>">
                                        BOOK NOW &nbsp; <span>+</span>
                                    </button>
                                    <button class="btn-global">
                                        <a rel="nofollow" href="<?php echo get_permalink($chill_tour->ID); ?>">
                                            Details &nbsp;
                                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16"
                                                fill="none">
                                                <path d="M4.08398 8H13.4173M13.4173 8L9.41732 4M13.4173 8L9.41732 12"
                                                    stroke="white" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </a>
                                    </button>
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                                            fill="none">
                                            <path
                                                d="M3.63845 12.5565C5.19545 14.1044 7.91084 16.2499 11.0002 16.2499C14.0895 16.2499 16.8043 14.1044 18.3614 12.5565C18.772 12.1482 18.978 11.9434 19.1088 11.5426C19.202 11.2566 19.202 10.7434 19.1088 10.4574C18.978 10.0566 18.772 9.85174 18.3613 9.44347C16.8043 7.89557 14.0895 5.75 11.0002 5.75C7.91084 5.75 5.19545 7.89557 3.63845 9.44347C3.2275 9.85202 3.022 10.0564 2.8912 10.4574C2.79791 10.7434 2.79791 11.2566 2.8912 11.5426C3.022 11.9436 3.22749 12.1479 3.63845 12.5565Z"
                                                stroke="#262626" stroke-width="1.75" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path
                                                d="M9.25 11C9.25 11.9665 10.0335 12.75 11 12.75C11.9665 12.75 12.75 11.9665 12.75 11C12.75 10.0335 11.9665 9.25 11 9.25C10.0335 9.25 9.25 10.0335 9.25 11Z"
                                                stroke="#262626" stroke-width="1.75" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                        wp_reset_postdata();
                    }
                    ?>
                </div>
                <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide"
                    aria-controls="swiper-wrapper-1559a70341b2825e" aria-disabled="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button"
                    aria-label="Previous slide" aria-controls="swiper-wrapper-1559a70341b2825e" aria-disabled="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                    </svg>
                </div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>
            <div class="tourList-swiper-info">
                <div class="tourList-swiper-info">
                    <?php
                    $chill_tours = get_field('moderate_level');
                    if ($chill_tours) {
                        foreach ($chill_tours as $chill_tour) {
                    ?>
                            <div class="tourList-slide-info-img-hover"
                                style="background: linear-gradient(180deg,rgba(0,0,0,0.7) 0%,rgba(0,0,0,0.70) 100%), url(<?php echo get_the_post_thumbnail_url($chill_tour->ID); ?>); background-position: center; background-size: cover; background-repeat: no-repeat;">
                                <div class="info-img-hover-header">
                                    <p class="info-img-hover-header-title">
                                        <?php echo get_the_title($chill_tour->ID); ?>
                                    </p>
                                    <div class="info-img-hover-header-price">
                                        <?php $tour_price = get_field('tour_price', $chill_tour->ID); ?>
                                        <span>From</span>
                                        <span>$<?php echo $tour_price ? $tour_price : '1000'; ?> USD</span>
                                    </div>
                                </div>
                                <div class="info-img-hover-sub">
                                    <div class="info-img-hover-sub-item">
                                        <img src="/wp-content/uploads/2024/05/Group-12.svg" alt="icon">
                                        <span>Duration:&nbsp;</span>
                                        <span class="title-item-list"> <?php if (get_field('duration', $chill_tour->ID)) {
                                                                            echo esc_html(get_field('duration', $chill_tour->ID));
                                                                        } ?> </span>
                                    </div>
                                    <div class="info-img-hover-sub-item">
                                        <img src="/wp-content/uploads/2024/05/ROAD-1.svg" alt="icon">
                                        <span> Tour Level:&nbsp; </span>
                                        <?php
                                        $terms = get_the_terms($chill_tour->ID, 'tour_level');
                                        if ($terms) {
                                            $term = array_shift($terms); //get ra term đầu tiền nếu tour có nhiều danh mục tour level
                                        ?>
                                            <span class="title-item-list"><?php echo $term->name; ?></span>
                                        <?php } else { ?>
                                            <span class="title-item-list">Chill Level Tours</span>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="info-img-hover-main">
                                    <div class="info-img-hover-main-highlight">
                                        <div>HIGHLIGHT</div>
                                        <?php
                                        $highlights = get_field('highlight', $chill_tour->ID);
                                        if ($highlights) {
                                            foreach ($highlights as $tour) {
                                        ?>
                                                <p>
                                                    <?php echo ($tour['content']); ?>
                                                </p>
                                            <?php }
                                        } else { ?>
                                            <p>- Off the beaten track</p>
                                            <p>- Motobike tour with local driver</p>
                                            <p>- Meeting more friend long life</p>
                                            <p>- Try Vietnam cuisine</p>
                                            <p>- Meditation/ swimming on waterfall</p>
                                            <p>- Family Dinner and more</p>
                                        <?php } ?>
                                    </div>
                                    <div class="info-img-hover-main-destination">
                                        <div>DESTINATIONS:</div>
                                        <ol>
                                            <?php
                                            $rows = get_field('destination', $chill_tour->ID);
                                            if ($rows) {
                                                foreach ($rows as $row) { ?>
                                                    <li><?php echo ($row['title']); ?></li>
                                            <?php   }
                                            } ?>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="tourList-category">
            <div class="tourList-category-left">
                <p class="tourList-category-title section-title">Chill Level Tours</p>
                <div class="tourList-category-left-container">
                    <img class="arrow-down" src="/wp-content/uploads/2023/11/arrowdown.svg" alt="icon" />
                    <div class="tourList-category-short-description">
                        <?php
                        $taxonomy_slug = 'chill';
                        $term = get_term_by('slug', $taxonomy_slug, 'tour_level');
                        if ($term) {
                            $term_description = $term->description;
                            $skill_levels = get_field('skill_levels', 'tour_level_' . $term->term_id);
                            $level = get_field('level', 'tour_level_' . $term->term_id);
                        }

                        ?>
                        <div>
                            <p>
                                <?php echo $term_description; ?>
                            </p>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img alt="icon" src="/wp-content/uploads/2023/11/freedomicon.svg" />
                                    <span> Riding skill levels: </span>
                                </div>
                                <span class="year"><?php echo $skill_levels; ?> </span>
                            </div>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img alt="icon" src="/wp-content/uploads/2023/11/ROAD.svg" />
                                    <span> Offroad: </span>
                                </div>
                                <span><?php echo $level; ?></span>
                            </div>
                        </div>
                        <!--             <a class="btn-global" href="<?php echo get_term_link($term); ?>" target="_blank"> View all </a> -->
                        <a class="btn-global" rel="nofollow" href="/motorbike-tours-vietnam?level=Chill Level Tours">
                            View all </a>
                    </div>
                </div>
            </div>
            <div class="swiper tourListSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-9d9c2738fd7f4eb4" aria-live="polite">
                    <?php
                    $chill_tours = get_field('chill_level');
                    if ($chill_tours) {
                        foreach ($chill_tours as $chill_tour) {
                    ?>
                            <div class="swiper-slide">
                                <div class="tourList-slide-info">
                                    <div class="tourList-slide-info-img">
                                        <a href="<?php echo get_permalink($chill_tour->ID); ?>">
                                            <?php
                                            $thumbnail_id = get_post_thumbnail_id($chill_tour->ID);
                                            $alt_text = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
                                            ?>
                                            <img src="<?php echo get_the_post_thumbnail_url($chill_tour->ID); ?>" width="768"
                                                height="405" class="" alt="<?php echo $alt_text; ?>" decoding="async"
                                                data-sizes="(max-width: 768px) 100vw, 768px" />
                                        </a>
                                    </div>
                                    <?php
                                    $tour_price = get_field('tour_price', $chill_tour->ID);
                                    ?>
                                    <div class="tour-item-price">
                                        From
                                        <span>
                                            $<?php echo $tour_price ? $tour_price : '1000'; ?>
                                            USD
                                        </span>
                                    </div>

                                    <p class="tour-item-title">
                                        <a href="<?php echo get_permalink($chill_tour->ID); ?>">
                                            <?php echo get_the_title($chill_tour->ID); ?> </a>
                                    </p>
                                    <div class="tour-info-list">
                                        <div class="tour-info-detail-item">
                                            <img src="/wp-content/uploads/2023/12/Group-1.svg" alt="icon" />
                                            <span> Duration:&nbsp; </span>
                                            <span class="title-item-list">
                                                <?php $duration = get_field('duration', $chill_tour->ID);
                                                if ($duration) {
                                                    echo esc_html($duration);
                                                }
                                                ?>
                                            </span>
                                        </div>
                                        <div class="tour-info-detail-item">
                                            <img alt="icon" src="/wp-content/uploads/2023/12/Component-147.svg" />
                                            <span> Destinations:&nbsp; </span>
                                            <span class="title-item-list">
                                                <?php echo esc_html(get_field('short_destination', $chill_tour->ID)); ?>
                                            </span>
                                        </div>
                                        <div class="tour-info-detail-item">
                                            <img alt="icon" src="/wp-content/uploads/2023/12/ROAD.svg" />
                                            <span> Tour Level:&nbsp; </span>
                                            <?php
                                            $terms = get_the_terms($chill_tour->ID, 'tour_level');
                                            if ($terms) {
                                                $term = array_shift($terms); //get ra term đầu tiền nếu tour có nhiều danh mục tour level
                                            ?>
                                                <span class="title-item-list"><?php echo $term->name; ?></span>
                                            <?php } else { ?>
                                                <span class="title-item-list">Chill Level Tours</span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="tourList-slide-info-img-hover-mb">
                                        <div class="tourList-slide-info-img-hover-mb-con">
                                            <div class="tourList-slide-info-img-hover-mb-sub-con">
                                                <div class="info-img-hover-main">
                                                    <div class="info-img-hover-main-highlight">
                                                        <div>HIGHLIGHT</div>
                                                        <?php
                                                        $highlights = get_field('highlight', $chill_tour->ID);
                                                        if ($highlights) {
                                                            foreach ($highlights as $tour) {
                                                        ?>
                                                                <p>
                                                                    <?php echo ($tour['content']); ?>
                                                                </p>
                                                            <?php }
                                                        } else { ?>
                                                            <p>- Off the beaten track</p>
                                                            <p>- Motobike tour with local driver</p>
                                                            <p>- Meeting more friend long life</p>
                                                            <p>- Try Vietnam cuisine</p>
                                                            <p>- Meditation/ swimming on waterfall</p>
                                                            <p>- Family Dinner and more</p>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="info-img-hover-main-destination">
                                                        <div>DESTINATIONS:</div>
                                                        <ol>
                                                            <?php
                                                            $rows = get_field('destination', $chill_tour->ID);
                                                            if ($rows) {
                                                                foreach ($rows as $row) { ?>
                                                                    <li><?php echo ($row['title']); ?></li>
                                                            <?php   }
                                                            } ?>
                                                        </ol>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tour-item-btn">
                                    <button class="book-tour-btn-g book-tour-by-item"
                                        data-slug="<?php echo $chill_tour->ID; ?>">
                                        BOOK NOW &nbsp; <span>+</span>
                                    </button>
                                    <button class="btn-global">
                                        <a rel="nofollow" href="<?php echo get_permalink($chill_tour->ID); ?>">
                                            Details &nbsp;
                                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16"
                                                fill="none">
                                                <path d="M4.08398 8H13.4173M13.4173 8L9.41732 4M13.4173 8L9.41732 12"
                                                    stroke="white" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </a>
                                    </button>
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                                            fill="none">
                                            <path
                                                d="M3.63845 12.5565C5.19545 14.1044 7.91084 16.2499 11.0002 16.2499C14.0895 16.2499 16.8043 14.1044 18.3614 12.5565C18.772 12.1482 18.978 11.9434 19.1088 11.5426C19.202 11.2566 19.202 10.7434 19.1088 10.4574C18.978 10.0566 18.772 9.85174 18.3613 9.44347C16.8043 7.89557 14.0895 5.75 11.0002 5.75C7.91084 5.75 5.19545 7.89557 3.63845 9.44347C3.2275 9.85202 3.022 10.0564 2.8912 10.4574C2.79791 10.7434 2.79791 11.2566 2.8912 11.5426C3.022 11.9436 3.22749 12.1479 3.63845 12.5565Z"
                                                stroke="#262626" stroke-width="1.75" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path
                                                d="M9.25 11C9.25 11.9665 10.0335 12.75 11 12.75C11.9665 12.75 12.75 11.9665 12.75 11C12.75 10.0335 11.9665 9.25 11 9.25C10.0335 9.25 9.25 10.0335 9.25 11Z"
                                                stroke="#262626" stroke-width="1.75" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                        wp_reset_postdata();
                    }
                    ?>

                </div>
                <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide"
                    aria-controls="swiper-wrapper-6bf3dc91058b3fb27" aria-disabled="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button"
                    aria-label="Previous slide" aria-controls="swiper-wrapper-6bf3dc91058b3fb27" aria-disabled="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                    </svg>
                </div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>
            <div class="tourList-swiper-info">
                <?php
                $chill_tours = get_field('chill_level');
                if ($chill_tours) {
                    foreach ($chill_tours as $chill_tour) {
                ?>
                        <div class="tourList-slide-info-img-hover"
                            style="background: linear-gradient(180deg,rgba(0,0,0,0.7) 0%,rgba(0,0,0,0.70) 100%), url(<?php echo get_the_post_thumbnail_url($chill_tour->ID); ?>); background-position: center; background-size: cover; background-repeat: no-repeat;">
                            <div class="info-img-hover-header">
                                <p class="info-img-hover-header-title">
                                    <?php echo get_the_title($chill_tour->ID); ?>
                                </p>
                                <div class="info-img-hover-header-price">
                                    <?php $tour_price = get_field('tour_price', $chill_tour->ID); ?>
                                    <span>From</span>
                                    <span>$<?php echo $tour_price ? $tour_price : '1000'; ?> USD</span>
                                </div>
                            </div>
                            <div class="info-img-hover-sub">
                                <div class="info-img-hover-sub-item">
                                    <img src="/wp-content/uploads/2024/05/Group-12.svg" alt="icon">
                                    <span>Duration:&nbsp;</span>
                                    <span class="title-item-list"> <?php if (get_field('duration', $chill_tour->ID)) {
                                                                        echo esc_html(get_field('duration', $chill_tour->ID));
                                                                    } ?> </span>
                                </div>
                                <div class="info-img-hover-sub-item">
                                    <img src="/wp-content/uploads/2024/05/ROAD-1.svg" alt="icon">
                                    <span> Tour Level:&nbsp; </span>
                                    <?php
                                    $terms = get_the_terms($chill_tour->ID, 'tour_level');
                                    if ($terms) {
                                        $term = array_shift($terms); //get ra term đầu tiền nếu tour có nhiều danh mục tour level
                                    ?>
                                        <span class="title-item-list"><?php echo $term->name; ?></span>
                                    <?php } else { ?>
                                        <span class="title-item-list">Chill Level Tours</span>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="info-img-hover-main">
                                <div class="info-img-hover-main-highlight">
                                    <div>HIGHLIGHT</div>
                                    <?php
                                    $highlights = get_field('highlight', $chill_tour->ID);
                                    if ($highlights) {
                                        foreach ($highlights as $tour) {
                                    ?>
                                            <p>
                                                <?php echo ($tour['content']); ?>
                                            </p>
                                        <?php }
                                    } else { ?>
                                        <p>- Off the beaten track</p>
                                        <p>- Motobike tour with local driver</p>
                                        <p>- Meeting more friend long life</p>
                                        <p>- Try Vietnam cuisine</p>
                                        <p>- Meditation/ swimming on waterfall</p>
                                        <p>- Family Dinner and more</p>
                                    <?php } ?>
                                </div>
                                <div class="info-img-hover-main-destination">
                                    <div>DESTINATIONS:</div>
                                    <ol>
                                        <?php
                                        $rows = get_field('destination', $chill_tour->ID);
                                        if ($rows) {
                                            foreach ($rows as $row) { ?>
                                                <li><?php echo ($row['title']); ?></li>
                                        <?php   }
                                        } ?>
                                    </ol>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                }
                ?>
            </div>

        </div>
    </div>
    <div class="customize-your-tour">
        <div class="customize-your-tour-overlay"></div>
        <img alt="" src="<?php echo esc_url(get_field('image_customize')); ?>"
            class="customize-your-tour-img-absolute" />
        <div class="box-container">
            <div class="customize-your-tour-text">
                <span class="section-title">
                    <?php echo esc_html(get_field('title_customize')); ?>
                </span>
                <img src="/wp-content/uploads/2024/01/Frame-1000005357.png" alt="icon" />
                <p>
                    <?php echo esc_html(get_field('description_customize')); ?>
                </p>
            </div>
            <button class="book-tour">
                <span>CUSTOMIZE <br />
                    TOUR NOW</span>
            </button>
        </div>
    </div>
    <?php get_template_part('template-parts/available-join/index'); ?>
    <div class="amazing-destinations">
        <p class="amazing-destinations-title section-title">
            AMAZING DESTINATIONS
        </p>
        <div class="amazing-destinations-select box-container">
            <div class="amazing-destinations-input">
                <div class="amazing-destinations-input-title">DISCOVER</div>
                <div class="amazing-destinations-input-selected discover">
                    <span class="text3">Choose one</span>
                    <!-- <div id="discoverh" type="discover" class="close">x</div> -->
                    <?php $term = get_terms(array('taxonomy' =>
                    'discover', 'hide_empty' => false)) ?>
                    <!--           <span data-slug="<?= $term[0]->slug  ?? '' ?>"><?= $term[0]->name ?? '' ?></span> -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <path d="M25.3333 12L16 21.3333L6.66666 12" stroke="#F96515" stroke-width="2.66667"
                            stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <ul>
                    <?php foreach ($term as $discover) : ?>
                        <li data-slug="<?= $discover->slug  ?? '' ?>">
                            <?= $discover->name ?>
                        </li>
                    <?php endforeach ?>
                </ul>
            </div>
            <div class="amazing-destinations-input">
                <div class="amazing-destinations-input-title">TRAILS IN</div>
                <div class="amazing-destinations-input-selected trail-in">
                    <!-- <div id="trail-inh" type="trail-in" class="close">x</div> -->
                    <?php $term = get_terms(array('taxonomy' =>
                    'trail', 'hide_empty' => false)) ?>
                    <!--           <span data-slug="<?= $term[0]->slug  ?? '' ?>"><?= $term[0]->name ?? '' ?></span> -->
                    <span class="text3">Choose one</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <path d="M25.3333 12L16 21.3333L6.66666 12" stroke="#F96515" stroke-width="2.66667"
                            stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <ul>
                    <?php foreach ($term as $trail) : ?>
                        <li data-slug="<?= $trail->slug  ?? '' ?>"><?= $trail->name ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
            <div class="amazing-destinations-input">
                <div class="amazing-destinations-input-title">FOR</div>
                <div class="amazing-destinations-input-selected exp">
                    <!-- <div id="exph" type="exp" class="close">x</div> -->
                    <?php $term = get_terms(array('taxonomy' =>
                    'experience', 'hide_empty' => false)); ?>
                    <!--           <span data-slug="<?= $term[0]->slug  ?? '' ?>"><?= $term[0]->name ?? '' ?></span> -->
                    <span class="text3">Choose one</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <path d="M25.3333 12L16 21.3333L6.66666 12" stroke="#F96515" stroke-width="2.66667"
                            stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <ul>
                    <?php foreach ($term as $experience) : ?>
                        <li data-slug="<?= $experience->slug  ?? '' ?>">
                            <?= $experience->name ?>
                        </li>
                    <?php endforeach ?>
                </ul>
            </div>
            <div class="amazing-destinations-input-title experience">
                EXPERIENCE RIDER
            </div>
        </div>
        <div class="swiper amazingDestinationSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
            <div class="swiper-wrapper" id="swiper-wrapper-ea8e9bd35a575624" aria-live="polite">
                <?php echo do_shortcode("[amazing_destination]"); ?>
            </div>
            <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide"
                aria-controls="swiper-wrapper-ea8e9bd35a575624" aria-disabled="false">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="1.6" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                </svg>
            </div>
            <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button"
                aria-label="Previous slide" aria-controls="swiper-wrapper-ea8e9bd35a575624" aria-disabled="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="white" stroke-width="1.6" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                </svg>
            </div>
            <div
                class="swiper-pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal">
                <span class="swiper-pagination-bullet swiper-pagination-bullet-active" tabindex="0" role="button"
                    aria-label="Go to slide 1" aria-current="true"></span><span class="swiper-pagination-bullet"
                    tabindex="0" role="button" aria-label="Go to slide 2"></span><span class="swiper-pagination-bullet"
                    tabindex="0" role="button" aria-label="Go to slide 3"></span><span class="swiper-pagination-bullet"
                    tabindex="0" role="button" aria-label="Go to slide 4"></span>
            </div>
            <div class="loader">
                <div class="loading"></div>
            </div>
        </div>
        <button class="btn-global">
            <a href="/destination" rel="nofollow">VIEW ALL</a>
        </button>
    </div>
    <div class="our-motobikes">
        <img alt="line" class="our-motorbikes-arrow1" src="/wp-content/uploads/2023/11/mtarrow1.svg" />
        <img alt="line" class="our-motorbikes-arrow2" src="/wp-content/uploads/2023/11/mtarrow2.svg" />
        <div class="our-motobikes-header box-container">
            <p class="section-title">WE CARE OUR MOTORBIKES</p>
            <p class="our-motorbikes-title2-mobile">
                LIKE THE WAY WE CARE OUR CUSTOMERS
            </p>
            <button class="btn-global" rel="nofollow">
                <a rel="nofollow" href="/our-motorcycles-in-vietnam">VIEW ALL</a>
            </button>
        </div>
        <div class="box-bike-mb">
            <div class="swiper ourMotobikeSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-5edc32c3d8b4056a" aria-live="polite">
                    <?php echo do_shortcode("[bike]"); ?>
                </div>
                <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide"
                    aria-controls="swiper-wrapper-5edc32c3d8b4056a" aria-disabled="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button"
                    aria-label="Previous slide" aria-controls="swiper-wrapper-5edc32c3d8b4056a" aria-disabled="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                    </svg>
                </div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>
        </div>
        <p class="our-motorbikes-title2 section-title">
            LIKE THE WAY WE CARE OUR CUSTOMERS
        </p>
    </div>
    <div class="customer-satisfaction box-container">
        <div class="customer-satisfaction-heading">
            <p class="section-title">CUSTOMER SATISFACTION IS OUR PRIDE</p>
            <a class="customer-satisfaction-btn"
                href="https://www.tripadvisor.com.vn/Attraction_Review-g293924-d5566628-Reviews-Vietnam_Motorbike_Tour_Expert-Hanoi.html"
                rel="nofollow" target="_blank">
                <button aria-label="View us" class="btn-global">View us on:</button>
                <button aria-label="View us">
                    <img alt="icon" src="/wp-content/uploads/2023/11/image-1815.svg" />
                </button>
            </a>
        </div>
        <div class="tripadvisor-container">
            <?php echo do_shortcode("[trustindex no-registration=tripadvisor]"); ?>
        </div>
        <a class="customer-satisfaction-btn-mb"
            href="https://www.tripadvisor.com.vn/Attraction_Review-g293924-d5566628-Reviews-Vietnam_Motorbike_Tour_Expert-Hanoi.html"
            target="_blank" rel="nofollow">
            <div>
                <button class="btn-global">View us on:</button>
                <button>
                    <img alt="icon" src="/wp-content/uploads/2023/11/image-1815.svg" />
                </button>
            </div>
        </a>
    </div>
    <div class="airport-pickup">
        <img alt="image" src="/wp-content/uploads/2023/12/image-1818.webp" />
        <div class="box-marquee-slide">
            <div class="swiper marqueeslide swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-1b43e962e0810ec73" aria-live="off" style="
            transition-duration: 5000ms;
            transform: translate3d(-923.2px, 0px, 0px);
          ">
                    <div class="swiper-slide marqueeslide-item" style="width: 461.6px" role="group" aria-label="2 / 5"
                        data-swiper-slide-index="1">
                        * Airport Pick-Up Included
                    </div>
                    <div class="swiper-slide marqueeslide-item swiper-slide-prev" style="width: 461.6px" role="group"
                        aria-label="3 / 5" data-swiper-slide-index="2">
                        * Airport Pick-Up Included
                    </div>
                    <div class="swiper-slide marqueeslide-item swiper-slide-active" style="width: 461.6px" role="group"
                        aria-label="4 / 5" data-swiper-slide-index="3">
                        * Airport Pick-Up Included
                    </div>
                    <div class="swiper-slide marqueeslide-item swiper-slide-next" role="group" aria-label="5 / 5"
                        data-swiper-slide-index="4" style="width: 461.6px">
                        * Airport Pick-Up Included
                    </div>
                    <div class="swiper-slide marqueeslide-item" style="width: 461.6px" role="group" aria-label="1 / 5"
                        data-swiper-slide-index="0">
                        * Airport Pick-Up Included
                    </div>
                </div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>
        </div>
    </div>
    <div class="tour-guide">
        <div class="tour-guide-header box-container">
            <p class="section-title">OUR EXPERIENCED TOUR GUIDES</p>
            <p>
                At Vietnam Motorbike Tour Expert, Tour Guides are a cheerful group that
                can show you the best places to visit, the best roads to ride, and the
                most authentic experiences to enjoy. Their knowledge and mindset will
                surprise riders while ensuring the safety, comfort, and fulfillment of
                satisfaction throughout the tour.
            </p>
            <button class="btn-global">
                <a href="/our-tour-guide" rel="nofollow">
                    OUR TOUR GUIDE
                </a>
            </button>
        </div>
        <div class="swiper tourGuideSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
            <div class="swiper-wrapper" id="swiper-wrapper-c8925f7dc44c1707" aria-live="polite">
                <?php echo do_shortcode("[agent]"); ?>
            </div>

            <div class="swiper-button-next">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="#262626" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                </svg>
            </div>
            <div class="swiper-button-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="#262626" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="maybe-ydk box-container">
        <div class="maybe-ydk-heading">
            <p class="section-title">MAYBE YOU DON’T KNOW</p>
            <button class="btn-global">
                <a href="/useful-blog" rel="nofollow">
                    SEE ALL
                </a>
            </button>
        </div>
        <div class="maybe-ydk-list">
            <?php
            // check is mobile
            //             $isMob = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "mobile"));
            if ($isMob == false) : ?>
                <div class="swiper maybeYdkSwiper pc swiper-initialized swiper-horizontal swiper-backface-hidden">
                    <div class="swiper-wrapper" id="swiper-wrapper-a4c1626b10e77b138" aria-live="polite">
                        <!-- loop -->
                        <?php
                        $args_my_query = array(
                            "post_type"    =>
                            "post",
                            'posts_per_page' => 5,
                            'orderby' => 'date',
                            'order' => 'DESC',
                        );
                        $my_query_blog = new WP_Query($args_my_query);
                        if ($my_query_blog->have_posts()) : ?>
                            <?php while ($my_query_blog->have_posts()) :
                                $my_query_blog->the_post(); ?>
                                <div class="swiper-slide">
                                    <a class="overlay-blog" href="<?php the_permalink() ?>">

                                    </a>
                                    <?php
                                    $thumbnail_id = get_post_thumbnail_id(get_the_ID());
                                    $alt_text = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
                                    ?>
                                    <img src="<?php the_post_thumbnail_url() ?>" width="768" height="439" class=""
                                        alt="<?php echo $alt_text ?>" decoding="async"
                                        data-sizes="(max-width: 768px) 100vw, 768px" />
                                    <div class="maybeYdk-category">
                                        <div>
                                            <?php
                                            $post_id = get_the_ID();
                                            $terms = wp_get_post_terms($post_id, 'post-category');
                                            if ($terms) {
                                            ?>
                                                <p><?php echo $terms[0]->name; ?></p>
                                            <?php }  ?>
                                        </div>
                                    </div>
                                    <div class="maybeYdk-title">
                                        <a href="<?php the_permalink() ?>"><?php the_title(); ?></a>
                                    </div>
                                    <div class="maybe-ydk-item-hover">
                                        <a href="<?php the_permalink() ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                                fill="none">
                                                <path d="M4.16675 10H15.8334M15.8334 10L10.8334 5M15.8334 10L10.8334 15"
                                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                </path>
                                            </svg>
                                        </a>
                                        <img alt="road" src="/wp-content/uploads/2023/11/sign-road.svg" alt="" />
                                    </div>
                                </div>

                            <?php
                            endwhile;
                            wp_reset_postdata(); ?>
                        <?php else : ?>
                            <p><?php _e('No post has been made yet.', 'flatsome'); ?></p>
                        <?php endif;
                        ?>
                        <!-- loop -->
                    </div>
                    <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide"
                        aria-controls="swiper-wrapper-a4c1626b10e77b138" aria-disabled="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M17.501 10.0007L13.3343 5.83398M17.501 10.0007L13.3343 14.1673M17.501 10.0007H2.50098"
                                stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button"
                        aria-label="Previous slide" aria-controls="swiper-wrapper-a4c1626b10e77b138" aria-disabled="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path
                                d="M2.50098 10.0007L6.66764 5.83398M2.50098 10.0007L6.66764 14.1673M2.50098 10.0007H17.501"
                                stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <div class="swiper-pagination swiper-pagination-fraction swiper-pagination-horizontal">
                        <span class="swiper-pagination-current">1</span> /
                        <span class="swiper-pagination-total">5</span>
                    </div>
                    <div class="swiper-pagination-mb"></div>
                    <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                </div>
            <?php
            // end check mobile
            endif;
            ?>

            <div class="swiper maybeYdkSwiper mb swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-a4c1626b10e77b138" aria-live="polite">
                    <!-- loop -->
                    <?php
                    // Query for the latest posts
                    $args_my_query = array(
                        "post_type" => "post",
                        'posts_per_page' => 5,
                        'orderby' => 'date',
                        'order' => 'DESC',
                    );
                    $my_query_blog = new WP_Query($args_my_query);

                    // Get the featured posts
                    $featured_posts = get_field('post_maybe');
                    $combined_posts = array();

                    // Check if WP_Query has posts
                    if ($my_query_blog->have_posts()) {
                        while ($my_query_blog->have_posts()) {
                            $my_query_blog->the_post();
                            $combined_posts[] = $post;
                        }
                    }

                    // Check if there are featured posts
                    if ($featured_posts) {
                        foreach ($featured_posts as $post) {
                            setup_postdata($post);
                            $combined_posts[] = $post;
                        }
                    }

                    // Reset post data
                    wp_reset_postdata();

                    // Remove duplicates if any
                    $combined_posts = array_unique($combined_posts, SORT_REGULAR);

                    // Display the combined posts
                    if (!empty($combined_posts)) {
                        foreach ($combined_posts as $post) {
                            setup_postdata($post);
                    ?>
                            <div class="swiper-slide">
                                <a class="overlay-blog" href="<?php the_permalink() ?>"></a>
                                <?php
                                $thumbnail_id = get_post_thumbnail_id(get_the_ID());
                                $alt_text = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
                                ?>
                                <img src="<?php the_post_thumbnail_url() ?>" width="768" height="439" class=""
                                    alt="<?php echo $alt_text ?>" decoding="async"
                                    data-sizes="(max-width: 768px) 100vw, 768px" />
                                <div class="maybeYdk-category">
                                    <div>
                                        <?php
                                        $post_id = get_the_ID();
                                        $terms = wp_get_post_terms($post_id, 'post-category');
                                        if ($terms) {
                                        ?>
                                            <p><?php echo $terms[0]->name; ?></p>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="maybeYdk-title">
                                    <a href="<?php the_permalink() ?>"><?php the_title(); ?></a>
                                </div>
                                <div class="maybe-ydk-item-hover">
                                    <a href="<?php the_permalink() ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                            fill="none">
                                            <path d="M4.16675 10H15.8334M15.8334 10L10.8334 5M15.8334 10L10.8334 15"
                                                stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            </path>
                                        </svg>
                                    </a>
                                    <img alt="road" src="/wp-content/uploads/2023/11/sign-road.svg" alt="" />
                                </div>
                            </div>
                        <?php
                        }
                        wp_reset_postdata();
                    } else {
                        ?>
                        <p><?php _e('No post has been made yet.', 'flatsome'); ?></p>
                    <?php
                    }
                    ?>
                    <!-- loop -->
                </div>
                <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide"
                    aria-controls="swiper-wrapper-a4c1626b10e77b138" aria-disabled="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M17.501 10.0007L13.3343 5.83398M17.501 10.0007L13.3343 14.1673M17.501 10.0007H2.50098"
                            stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button"
                    aria-label="Previous slide" aria-controls="swiper-wrapper-a4c1626b10e77b138" aria-disabled="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path
                            d="M2.50098 10.0007L6.66764 5.83398M2.50098 10.0007L6.66764 14.1673M2.50098 10.0007H17.501"
                            stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="swiper-pagination swiper-pagination-fraction swiper-pagination-horizontal">
                    <span class="swiper-pagination-current">1</span> /
                    <span class="swiper-pagination-total">5</span>
                </div>
                <div class="swiper-pagination-mb"></div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>

            <!-- loop -->

            <?php
            $featured_posts = get_field('post_maybe');
            if ($featured_posts) {
                foreach ($featured_posts as $post) {
                    setup_postdata($post);

            ?>
                    <div class="maybe-ydk-item">
                        <a class="overlay-blog" href="<?php the_permalink() ?>"></a>
                        <?php
                        $thumbnail_id = get_post_thumbnail_id($post->ID);
                        $alt_text = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
                        ?>
                        <img src="<?php the_post_thumbnail_url() ?>" width="643" height="313" class=""
                            alt="<?php echo $alt_text; ?>" decoding="async" data-sizes="(max-width: 643px) 100vw, 643px" />
                        <div class="maybeYdk-category">
                            <div>
                                <?php
                                $post_id = get_the_ID();
                                $terms = wp_get_post_terms($post_id, 'post-category');
                                if ($terms) {
                                    // $term_image = get_field('image', 'tag_name_' . $cat->term_id);
                                ?>
                                    <p><?php echo $terms[0]->name; ?></p>
                                <?php }  ?>
                            </div>
                        </div>
                        <div class="maybeYdk-title">
                            <a href="<?php the_permalink() ?>"><?php the_title(); ?></a>
                        </div>
                        <div class="maybe-ydk-item-hover">
                            <a href="<?php the_permalink() ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M4.16675 10H15.8334M15.8334 10L10.8334 5M15.8334 10L10.8334 15" stroke="white"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </a>
                            <img src="/wp-content/uploads/2024/05/sign-road.svg" alt="" />
                        </div>
                    </div>

            <?php }
                wp_reset_postdata();
            } ?>

            <!-- loop -->
        </div>
        <div class="button-seeall-mobile">
            <button class="btn-global">
                <a href="/useful-blog/">
                    SEE ALL
                </a>
            </button>
        </div>
    </div>

    <div class="faq box-container">
        <img alt="fagImage" class="faq-main-picture" src="/wp-content/uploads/2024/03/faqimg.webp" />
        <div class="faq-container">
            <p class="section-title">FAQs</p>
            <div class="faq-list">
                <div class="faq-list-left">
                    <?php
                    $rows = get_field('list_fqa');
                    if ($rows) {
                        for ($k = 0; $k < count($rows); $k++) {
                            if ($k % 2 === 0) {
                                // 							foreach( $rows as $row ) { 
                    ?>
                                <div class="faq-item">
                                    <div class="faq-item-visible">
                                        <span><?php echo $rows[$k]['question'] ?></span>
                                        <div class="faq-item-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                                fill="none">
                                                <path d="M15 10L5 10" stroke="#E35C13" stroke-width="2.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                                fill="none">
                                                <path d="M15 10L10 10M10 10L5 10M10 10L10 15M10 10L10 5" stroke="#6A6A6A"
                                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="content-faq"><?php echo $rows[$k]['answear']; ?></div>
                                </div>
                    <?php }
                        }
                    } ?>
                </div>

                <div class="faq-list-right">
                    <?php
                    $rows = get_field('list_fqa');
                    if ($rows) {
                        for ($k = 0; $k < count($rows); $k++) {
                            if ($k % 2 !== 0) {

                    ?>
                                <div class="faq-item">
                                    <div class="faq-item-visible">
                                        <span><?php echo $rows[$k]['question'] ?></span>
                                        <div class="faq-item-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                                fill="none">
                                                <path d="M15 10L5 10" stroke="#E35C13" stroke-width="2.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                                fill="none">
                                                <path d="M15 10L10 10M10 10L5 10M10 10L10 15M10 10L10 5" stroke="#6A6A6A"
                                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="content-faq"><?php echo $rows[$k]['answear']; ?></div>
                                </div>
                    <?php }
                        }
                    } ?>
                </div>
            </div>
        </div>
    </div>
    <div class="best-vietname-mb box-container">

        <div>
            <?php if (wp_is_mobile()): ?>
                <h2 class="section-title-mobile">
                    Best Vietnam Motorbike Tour - Motorcycle Tour in Vietnam
                </h2>
            <?php endif; ?>
            <img alt="" class="faq-main-picture-mobile" src="/wp-content/uploads/2023/11/faqimg.webp" />
        </div>
        <div class="best-content">
            <h2 class="section-title-mobile">
                Best Vietnam Motorbike Tour - Motorcycle Tour in Vietnam
            </h2>
            <?php echo the_content()
            ?>
        </div>
        <button>
            SEE MORE
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                <path d="M3.83333 6L8.5 10.6667L13.1667 6" stroke="#262626" stroke-width="1.33333"
                    stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </button>
        <button>
            COLLAPSE
            <svg style="transform: rotate(180deg)" xmlns="http://www.w3.org/2000/svg" width="17" height="16"
                viewBox="0 0 17 16" fill="none">
                <path d="M3.83333 6L8.5 10.6667L13.1667 6" stroke="#262626" stroke-width="1.33333"
                    stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </button>
    </div>
</main>
<!-- <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->
<script src="<?php echo get_theme_file_uri() . '/assets/js/homepagev4.js?v=1.19'; ?>"> </script>
<script src="<?php echo get_theme_file_uri() . '/assets/js/appv08.js?v=1.54'; ?>"> </script>
<?php get_footer(); ?>