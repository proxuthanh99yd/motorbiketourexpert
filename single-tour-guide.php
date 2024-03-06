<?php
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
wp_enqueue_style('tourDetail', get_theme_file_uri() . '/assets/css/tourDetail.css');

get_header();

global $post;

$post_id = get_the_ID();
global $all_categories;
// $terms = wp_get_post_terms($post_id, 'real_type');
// if (!empty($terms) && !is_wp_error($terms)) {class="call-now"
//   $category_names = array();
//   foreach ($terms as $term) {
//     $category_names[] = $term->name;
//   }
//   $all_categories = implode(', ', $category_names);
// }
?>

<!-- banner -->
<style>
    .tour-infomation>.infomation-left>.info-date {
        display: none !important;
    }

    .youtube-video,
    .youtube-video iframe {
        width: 100%;
        height: 100%;
    }

    .youtube-video {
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
        transform: translate(-50%, -50%);
        cursor: pointer;
    }

    #tour_Details .expand-all2>span {
        color: #262626;
        text-align: right;
        font-size: 1rem;
        font-weight: 800;
        line-height: 120%;
    }

    #about-tour-detail .text-center-item>div>span,
    #about-tour-detail .text-content-left>.title>span {
        color: #262626;
        font-size: 1rem;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: 0.03733rem;
    }

    .tour-item-btn>button a>span {
        color: #fff;
    }

    .info-img-hover-main-highlight p {
        color: #f1f1f1;
        font-size: 0.875rem;
        font-weight: 400;
        line-height: 150%;
        letter-spacing: 0.00219rem;
        margin-bottom: 0.25rem;
    }

    #videoInfo>.video>iframe {
        width: 100%;
        height: 100%;
        border: none;
    }

    .tourList-slide-info-img-hover>img {
        position: absolute;
        z-index: -1;
        width: 100%;
        height: 100%;
        top: 0;
        bottom: 0;
        left: 0;
    }

    #videoInfo {
        margin-bottom: 3.75rem;
    }

    #overview .hightlight-info>p {
        padding-left: 0;
    }

    #tour_Details .title-tour-detail .collapseAll2,
    #tour_Details .collapseAll {
        display: none;
        color: #262626;
        text-align: right;
        font-size: 1rem;
        font-weight: 800;
        line-height: 120%;
        letter-spacing: 0.0125rem;
    }

    #tour_Details .collapseAll2,
    #tour_Details .expand-all2 {
        cursor: pointer;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #262626;
    }

    .icon-open-popup>.popUp-about-tour {
        z-index: 5;
    }

    #about-tour-detail .tour-price .title>span,
    #about-tour-detail .important-notes .title>span,
    #about-tour-detail .what-include .title>span,
    #about-tour-detail .booking-condition>.title>span {
        color: #1A1A1A;
        font-weight: 700;
        font-size: 1.5rem;
    }

    @media screen and (max-width: 767px) {
        #tour_Details .expand-all2>span {
            font-size: 3.2rem;
        }

        #about-tour-detail .tour-price .title>span,
        #about-tour-detail .important-notes .title>span,
        #about-tour-detail .what-include .title>span,
        #about-tour-detail .booking-condition>.title>span {
            font-size: 4.26667rem;
        }

        #about-tour-detail .text-center-item>div>span,
        #about-tour-detail .text-content-left>.title>span {
            font-size: 3.73333rem;
            letter-spacing: 0.03733rem;
        }

        #about-tour-detail {
            padding-top: 16rem;
        }

        .tour-item-btn>button a>span {
            display: none;
        }

        #tour_Details .title-tour-detail>h2 {
            opacity: 0;
            visibility: hidden;
        }

        #tour_Details .title-tour-detail .collapseAll2>span,
        #tour_Details .expand-all>span,
        #tour_Details .collapseAll>span,
        #tour_Details .expand-all2>span {
            font-size: 3.2rem;
        }
    }

    @media screen and (min-width: 768px) {
        .text-content-center {
            position: relative;
            left: -1.6rem;
        }

        .overview-right-bot .overview-bot-item:first-child {
            width: 17.7rem;
        }

        .booking-condition .text-content-left {
            position: relative;
            left: -2rem;
        }
    }

    #tourDetail_banner .slide-banner .overlay_slide_banner {
        position: absolute;
        width: 100%;
        left: 0;
        bottom: 0;
        height: 16.5625rem;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.00) 0%, rgba(0, 0, 0, 0.61) 37.7%, #000 83.11%);
        z-index: 2
    }

    .icon-open-popup>.popUp-about-tour>.destination li {
        color: #454545;
        font-size: 0.875rem;
        line-height: 150%;
        letter-spacing: 0.00219rem;
        transition: all 0.3s;
        list-style-type: decimal;
    }

    .icon-open-popup>.popUp-about-tour>.destination li:hover {
        color: #E35C13;
    }

    .overview-left {
        width: 40%;
    }

    .overview-left>div:first-child {
        display: flex;
        align-items: center;
    }

    .overview-left>div:first-child>img,
    #overview .overview-bot-item>div>img,
    .overview-left>div>img {
        margin-right: 0.5rem;
    }

    .overview-right .overview-right-top>div {
        display: flex;
        align-items: center;
    }

    .overview-right .overview-right-top>div>img {
        margin-right: 0.5rem;
    }

    #about-tour-detail .tour-price .title img,
    #about-tour-detail .important-notes .title img,
    #about-tour-detail .what-include .title img,
    #about-tour-detail .booking-condition>.title img {
        width: 2rem;
        height: 2rem;
    }

    #tour_Details .detail-day>div:nth-child(2) {
        padding-bottom: 3rem;
    }

    #tour_Details .detail-day>div>p {
        height: auto;
    }

    #tour_Details .detail-day .overlay-text {
        width: 100%;
    }

    .destination-mb>div:first-child {
        display: flex;
        align-items: center;
    }

    .tour-infomation>.infomation-left>.info-date {
        display: flex;
        align-items: center;
        margin-bottom: 0.87rem;
    }

    .infomation-left>.info-date>.info_departure_date,
    .infomation-left>.info-date>.info_end_date {
        display: flex;
        flex-direction: column;
        width: 9rem;
        padding: 0.75rem;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        position: relative;
    }

    .info-date>.info_departure_date {
        margin-right: 0.5rem;
    }

    .info-date>.info_departure_date>img,
    .info-date>.info_end_date>img {
        position: absolute;
        bottom: 0;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1;
        width: 100%;
        background: rgba(0, 0, 0, 0.53);
        backdrop-filter: blur(10px);
    }

    .info-date>.info_departure_date>span:first-child,
    .info-date>.info_end_date>span:first-child {
        color: #FFF;
        text-align: center;
        font-size: 0.75rem;
        font-weight: 800;
        line-height: 120%;
        letter-spacing: 0.00375rem;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 2;
    }

    .info-date>.info_departure_date>span:nth-child(2),
    .info-date>.info_end_date>span:nth-child(2) {
        color: #F1F1F1;
        text-align: center;
        font-size: 1.25rem;
        font-weight: 800;
        line-height: 120%;
        position: relative;
        z-index: 2;
    }

    #tourDetail_banner .tour-infomation .infomation-right>div>.button-join {
        flex-direction: column;
        width: 13.1875rem;
        height: 3.5rem;
        padding: 0.625rem 1.25rem;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background: #fff;
        transition: all 0.3s;
        cursor: pointer;
        display: flex;
        margin-left: 1rem;
    }

    .infomation-right>div>.button-join>span {
        color: #262626;
        text-align: center;
        font-size: 0.875rem;
        font-weight: 800;
        line-height: 120%;
        transition: all 0.3s;

    }

    .infomation-right>div>.button-join>span:last-child {
        color: #6A6A6A;
        margin-top: 0.25rem;
    }

    .infomation-right>div>.button-join:hover>span {
        color: #fff;
    }

    .infomation-right>div>.button-join:hover {
        background: #F96515 !important;
    }

    #tour_Details .tour_Details_day {
        transition: all 0.5s;
        background: #fff;
    }

    #tour_Details .slide-day {
        transition: all 0.5s;
    }

    #videoInfo .book-now {
        border-radius: 50%;
        transition: all 0.3s;
        background: #FF5900;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
    }

    #videoInfo .book-now>span {
        font-size: 1.25rem;
        color: #fff;
        font-weight: 700;
    }

    .call-now span {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, 50%);
        color: #262626;
        font-weight: 700;
    }

    .call-now img {
        width: 100%;
        height: 100%;
    }

    @media screen and (min-width: 768px) {

        .swiper-button-next-custom svg,
        .swiper-button-prev-custom svg {
            width: 1.5rem;
            height: 1.5rem;
        }

        #videoInfo .call-now {
            top: 19rem;
            left: 6.25rem;
            border-radius: 50%;
            transition: all 0.3s;
        }

        #videoInfo .call-now:hover {
            background: #fff
        }

        #videoInfo .book-now:hover {
            background: #F96515;
        }

        #video-banner>iframe {
            object-fit: cover;
            width: 74.6875rem;
            height: 42rem;
        }
    }

    @media only screen and (max-width: 767px) {

        .swiper-button-next-custom svg,
        .swiper-button-prev-custom svg {
            width: 4rem;
            height: 4rem;
        }

        .call-now span {
            font-size: 3.73333rem;
        }

        .info-img-hover-main-highlight p {
            font-size: 3.7333rem;
            color: #262626;
        }

        #videoInfo .book-now>span {
            font-size: 3.7333rem;
        }

        .overview-infomation p {
            padding-left: 6.56rem;
        }

        #tourDetail_banner .slide-banner .overlay_slide_banner {
            display: none;
        }

        .overview-left>div:first-child>img,
        #overview .overview-bot-item>div>img,
        .overview-left>div>img {
            margin-right: 2.13rem;
        }

        .destination-mb .list-destination-mb>li {
            color: #262626;
            font-size: 3.73333rem;
            font-weight: 700;
            line-height: 120%;
            letter-spacing: 0.03733rem;
            list-style-type: decimal;
        }

        #tour_Details .detail-day>div:nth-child(2) {
            padding-bottom: 10rem;
        }

        #intinery .swiper_tour_day .swiper-slide img {
            height: 28rem;
        }

        #about-tour-detail .tour-price .title img,
        #about-tour-detail .important-notes .title img,
        #about-tour-detail .what-include .title img,
        #about-tour-detail .booking-condition>.title img {
            width: 5.33333rem;
            height: 5.33333rem;
        }

        #videoInfo {
            margin-bottom: 16rem;
        }

        .tour-level-mb>span:nth-child(2) {
            margin: 0 2.13rem;
            color: #6A6A6A;
            font-size: 3.73333rem;
            line-height: 120%;
            letter-spacing: 0.03733rem;
        }

        .tour-level-mb>span:nth-child(3) {
            color: #262626;
            font-size: 3.73333rem;
            font-weight: 800;
            line-height: 120%;
            letter-spacing: 0.03733rem;
        }
    }

    .tour-prices-bikes-table {
        margin-top: 2.5rem;
    }

    .tour-prices-bikes-table-title>span:nth-child(1),
    .tour-prices-bikes-table-title>span:nth-child(2) {
        color: #262626;
        font-size: 1rem;
        font-style: normal;
        font-weight: 800;
        line-height: 120%;
        /* 1.2rem */
        letter-spacing: 0.0125rem;
    }

    .tour-prices-bikes-table-title>span:nth-child(2) {
        color: #E35C13;
    }

    .tour-prices-bikes-table-list {
        margin-top: 1.31rem;
        display: flex;
    }

    /* @media screen and (min-width: 768px) {
    width: 74.5%;
} */

    .heading-table-top {
        max-width: 13rem;
        height: 13.3125rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 1.31rem 1rem;
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid #A9A9A9;
    }

    .heading-table-top::before {
        content: '';
        position: absolute;
        width: 150%;
        height: 1px;
        top: 0;
        left: 0;
        transform: rotate(46deg);
        transform-origin: left;
        background: #A9A9A9;
    }

    .heading-table-bottom {
        display: flex;
        flex-direction: column;
    }

    .tour-prices-bikes-table-heading {
        border: 1px solid #A9A9A9;
    }

    .heading-table-top>span {
        color: #3D3D3D;
        font-size: 1.25rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        /* 1.5rem */
    }

    .heading-table-top>span:nth-child(1) {
        text-align: right;
    }

    .heading-table-bottom {
        padding: 1.25rem;
    }

    .heading-table-bottom>span:not(:last-child) {
        margin-bottom: 1.5rem;
    }

    .heading-table-bottom>span {
        color: #3D3D3D;
        font-size: 1rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        /* 1.2rem */
        letter-spacing: 0.0125rem;
    }

    .tour-prices-bikes-table-item {
        width: 17.3125rem;
    }

    .group-size-detail>span:nth-child(1) {
        display: none;
    }

    .item-top-name {
        background: #262626;
        display: flex;
        justify-content: space-between;
        align-items: center;
        min-height: 1.9375rem;
    }

    .item-top-name span {
        color: #F1F1F1;
        font-size: 0.875rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        /* 1.05rem */
        letter-spacing: 0.00875rem;
        padding: 0 0.75rem;
    }

    .item-top-name button {
        border: 1px solid #C5C5C5;
        background: #FFF;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 1.9375rem;
        width: 1.9375rem;
        cursor: pointer;
        transition: all 300ms;
    }

    .item-top-name button:hover {
        background: #F96515;
    }

    .item-top-name button svg {
        width: 1.3125rem;
        height: auto;
    }

    .item-top-name button:hover path {
        stroke: #fff;
    }

    .item-top-img {
        width: 100%;
        height: 11.4rem;
        border-bottom: 1px solid #A9A9A9;
        overflow: hidden;
    }

    .item-top-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: all 300ms;
    }

    .item-bottom {
        display: flex;
        flex-direction: column;
        padding: 1.25rem;
    }

    .item-bottom span {
        text-align: center;
        color: #E35C13;
        font-size: 1rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        /* 1.2rem */
        letter-spacing: 0.0125rem;
    }

    .group-size-detail:not(:last-child) {
        margin-bottom: 1.5rem;
    }

    .group-size-detail {
        display: flex;
        justify-content: center;
    }

    .tour-prices-bikes-table-item {
        border: 1px solid #A9A9A9;
        border-left: 0px;
    }

    .item-top {
        position: relative;
    }

    .item-hover-details {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 6.25rem;
        height: 6.25rem;
        padding: 2.25rem 1.3125rem 1.3125rem 1.25rem;
        transform: translate(-50%, -50%);
        border-radius: 62.5rem;
        background: rgba(249, 101, 21, 0.80);
        backdrop-filter: blur(2.5px);
        visibility: hidden;
        opacity: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #FFF;
        font-size: 1rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        /* 1.2rem */
        letter-spacing: 0.0125rem;
        cursor: pointer;
        transition: all 300ms;
    }

    .item-hover-details svg {
        width: 1.5rem;
        height: auto;
    }

    .item-top:hover .item-hover-details {
        visibility: visible;
        opacity: 1;
    }

    .item-top:hover .item-top-img img {
        transform: scale(1.1);
    }

    .tour-prices-info-list {
        margin-top: 6.25rem;
        background-image: linear-gradient(to right, rgba(197, 197, 197, 1) 50%, rgba(197, 197, 197, 0) 0%);
        background-position: top;
        background-size: 15px 1px;
        background-repeat: repeat-x;
    }

    .tour-prices-info-item {
        display: flex;
        justify-content: space-between;
        padding: 0 calc((100% - 87.5rem) / 2);
    }

    .tour-prices-info-item:not(:first-child) {
        margin-top: 3.75rem;
        padding-bottom: 3.75rem;
        background-image: linear-gradient(to right, rgba(197, 197, 197, 1) 50%, rgba(197, 197, 197, 0) 0%);
        background-position: bottom;
        background-size: 15px 1px;
        background-repeat: repeat-x;
    }

    .tour-prices-info-item:first-child {
        padding-top: 3.75rem;
        padding-bottom: 3.75rem;
        background-image: linear-gradient(to right, rgba(197, 197, 197, 1) 50%, rgba(197, 197, 197, 0) 0%);
        background-position: bottom;
        background-size: 15px 1px;
        background-repeat: repeat-x;
    }

    .tour-prices-info-item-content {
        width: 50.4375rem;
        color: #3D3D3D;
        font-size: 0.875rem;
        font-style: normal;
        font-weight: 400;
        line-height: 150%;
        /* 1.3125rem */
        letter-spacing: 0.00219rem;
    }

    .tour-prices-info-item-content ul li:not(:first-child),
    .tour-prices-info-item-content p:not(:first-child) {
        margin-top: 0.75rem;
    }

    .tour-prices-info-item-title {
        max-width: 25rem;
        display: flex;
        align-items: center;
        height: fit-content;
    }

    .tour-prices-info-item-title img {
        width: 2.25rem;
        height: auto;
        margin-right: 0.75rem;
    }

    .tour-prices-info-item-title h3 {
        color: #1A1A1A;
        font-size: 2rem;
        font-style: normal;
        font-weight: 800;
        line-height: 120%;
        /* 2.4rem */
        letter-spacing: 0.005rem;
        text-transform: uppercase;
    }

    .tour-prices-info-item-content ul {
        padding-left: 0;
        margin-top: 0;
        margin-bottom: 0;
    }

    .bike-info-gallery {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        margin-top: 0.63rem;
    }

    .bike-info-gallery-vid {
        width: 39.5625rem;
    }

    .bike-info-gallery-vid iframe {
        width: 100%;
        height: 22.25rem;
        object-fit: cover;
    }

    .bike-info-gallery-pictures {
        width: 26.54188rem;
    }

    .bikeGallerySwiper {
        height: 16.47831rem;
    }

    .bikeThumbSwiper {
        height: 100%;
        width: 100%;
        flex-shrink: 0;
    }

    .bikeGallerySwiper .swiper-slide img,
    .bikeThumbSwiper .swiper-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .bike-thumb-container {
        display: flex;
        justify-content: space-between;
        margin-top: 0.5rem;
        height: 5.30088rem;
    }

    .bike-thumb-fixed {
        flex-grow: 1;
        margin-left: 8px;
        position: relative;
    }

    .bike-thumb-fixed .bike-thumb-fixed-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .bike-thumb-number-left {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 2;
        display: flex;
        align-items: center;
    }

    .bike-thumb-fixed::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.50);
    }

    .bike-thumb-number-left img {
        width: 1.25rem;
        height: auto;
        margin-left: 0.37rem;
    }

    .bike-thumb-number-left span {
        color: #FFF;
        font-size: 1rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        /* 1.2rem */
        letter-spacing: 0.0125rem;
    }

    .bikeGallerySwiper .swiper-button-next::after,
    .bikeGallerySwiper .swiper-button-prev::after {
        display: none;
    }

    .bikeGallerySwiper .swiper-button-next,
    .bikeGallerySwiper .swiper-button-prev {
        width: 2.5rem;
        height: 2.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(0, 0, 0, 0.4);
        transition: all 300ms;
    }

    .bikeGallerySwiper .swiper-button-next {
        border-top-left-radius: 50%;
        border-bottom-left-radius: 50%;
        right: 0;
    }

    .bikeGallerySwiper .swiper-button-prev {
        border-top-right-radius: 50%;
        border-bottom-right-radius: 50%;
        left: 0;
    }

    .bikeGallerySwiper .swiper-button-next svg,
    .bikeGallerySwiper .swiper-button-prev svg {
        width: 1.25rem;
        height: auto;
    }

    .bikeGallerySwiper .swiper-button-next:hover,
    .bikeGallerySwiper .swiper-button-prev:hover {
        background: #F96515;
    }

    .bike-info-gallery-pictures>button {
        min-width: 12.1875rem;
        min-height: 3.5rem;
        background: #222;
        color: #fff;
        margin-top: 5.37rem;
    }

    .bike-info-gallery-pictures>button svg {
        width: 1.25rem;
        height: auto;
        margin-left: 0.5rem;
    }

    .bikes-specifications ul {
        width: 39.5625rem;
        margin-top: 1.5rem;
        margin-bottom: 0;
    }

    .contact-bike {
        width: 26.5625rem;
        height: 3.5rem;
        background: #222;
        color: #fff;
        margin-top: 1.5rem;
        border: 0px;
    }

    .contact-bike svg {
        width: 1.25rem;
        height: auto;
        margin-left: 0.5rem;
    }

    .bikes-specifications ul {
        list-style-type: none;
        padding: 0.75rem;
        display: grid;
        grid-template-columns: auto auto;
        border: 1px solid #A9A9A9;
    }

    .bikes-specifications li {
        display: flex;
        align-items: center;
    }

    .bikes-specifications li::before {
        content: '';
        display: inline-block;
        width: 1.25rem;
        height: 1.25rem;
        background: url(./assets/childAssets/Circle_Check.svg);
        background-repeat: no-repeat;
        background-position: center center;
        background-size: contain;
        margin-right: 0.5rem;
    }

    .bikes-specifications li span:nth-child(1) {
        color: #222;
        font-size: 0.875rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: 0.00875rem;
    }

    .bikes-specifications li span:nth-child(2) {
        color: #6A6A6A;
        font-size: 0.875rem;
        font-style: normal;
        font-weight: 400;
        line-height: 120%;
        letter-spacing: 0.00875rem;
        margin-left: 0.25rem;
    }

    .bike-info .section-title {
        color: #E35C13;
        font-size: 1.25rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%;
        /* 1.5rem */
    }

    .bike-popup {
        position: fixed;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        z-index: 999;
        visibility: hidden;
        opacity: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 300ms;
    }

    .bike-popup-overlay {
        background: rgba(34, 34, 34, 0.5);
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .bike-info {
        background: #fff;
        width: 82rem;
        height: 75vh;
        padding: 3.75rem 6.25rem;
        overflow: auto;
        display: none;
        z-index: 5;
        position: relative;
    }

    .bike-info.active {
        display: block;
    }

    .bike-popup.active {
        visibility: visible;
        opacity: 1;
    }

    .bike-popup-close {
        position: absolute;
        right: 0;
        top: 0;
        background: #262626;
        width: 2.75rem;
        height: 2.75rem;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
    }

    .bike-popup-close svg {
        width: 50%;
        height: auto;
    }

    .bikes-specifications-title {
        display: none;
    }

    .date_info_left {
        display: flex;
        margin-top: 0.5rem;
    }

    .date_info_left>div {
        width: 50%;
    }

    .date_info_left>div>div {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    /* 	.date_info_left > div:first-child{
		margin-right: 1.8rem;
	} */
    .date_info_left>div>div>img {
        margin-right: 0.5rem;
    }

    .date_info_left>div>span {
        color: #262626;
        font-weight: 700;
        padding-left: 1.8rem;
    }

    .overview-left>div:first-child>span,
    .overview-right .overview-right-top>div>span,
    #overview .overview-bot-item>div>span,
    .date_info_left>div>div>span {
        color: #6A6A6A;
        font-size: 0.875rem;
        line-height: 120%;
        letter-spacing: 0.00875rem;
    }

    @media only screen and (max-width: 767px) {

        #tour_Details .title-tour-detail .collapseAll2>svg,
        #tour_Details .expand-all>svg,
        #tour_Details .collapseAll>svg,
        #tour_Details .expand-all2>svg {
            width: 5rem;
            height: 5rem;
        }

        .date_info_left {
            margin-top: 4.27rem;
        }

        .date_info_left>div>div {
            margin-bottom: 1.5rem;
        }

        .date_info_left>div>div>img {
            width: 4.26667rem;
            height: 4.26667rem;
            margin-right: 2.13rem;
        }

        .overview-left>div:first-child>span,
        .overview-right .overview-right-top>div>span,
        #overview .overview-bot-item>div>span,
        .date_info_left>div>div>span {
            font-size: 3.73333rem;
            letter-spacing: 0.03733rem;
        }

        .tour-prices-bikes-table-heading {
            display: none;
        }

        .tour-prices-bikes-table-list {
            flex-direction: column;
            margin-top: 5.33rem;
        }

        .tour-prices-bikes-table-item {
            width: 100%;
        }

        .item-top-img {
            height: 56.8rem;
        }

        .item-top {
            display: flex;
        }

        .item-top-name span {
            font-size: 3.73333rem;
            letter-spacing: 0.03733rem;
            writing-mode: vertical-lr;
            transform: scale(-1);
            flex-grow: 1;
            text-align: center;
        }

        .item-top-name {
            flex-direction: column;
        }

        .item-top-name button {
            width: 12.8rem;
            height: 12.8rem;
        }

        .item-top-name button svg {
            width: 5.6rem;
        }

        .item-bottom span {
            font-size: 4.26667rem;
            letter-spacing: 0.05333rem;
        }

        .tour-prices-bikes-table {
            margin-top: 8.53rem;
        }

        .tour-prices-content-top {
            margin-top: 4.27rem;
        }

        .tour-prices-bikes-table-item:not(:last-child) {
            margin-bottom: 8.53rem;
        }

        .tour-prices-bikes-table-item {
            border-left: 1px solid #A9A9A9;
        }

        .tour-prices-content-bottom {
            margin-top: 3.2rem;
        }

        .tour-prices-content-top p,
        .tour-prices-content-bottom p {
            margin-top: 3.2rem;
        }

        .tour-prices-info-list {
            margin-top: 16rem;
        }

        .tour-prices-info-item {
            flex-direction: column;
        }

        .tour-prices-info-item-title img {
            width: 6.4rem;
            margin-right: 3.2rem;
        }

        .tour-prices-info-item-title h3 {
            font-size: 5.33333rem;
            letter-spacing: 0.01333rem;
        }

        .tour-prices-info-item-title {
            max-width: 100%;
        }

        .tour-prices-info-item-content {
            width: 100%;
            font-size: 3.73333rem;
            letter-spacing: 0.00933rem;
            margin-top: 4.27rem;
        }

        .tour-prices-info-item-content ul {
            padding-left: 6rem;
        }

        .tour-prices-info-item-content ul li:not(:first-child),
        .tour-prices-info-item-content p:not(:first-child) {
            margin-top: 3.2rem;
        }

        .group-size-detail {
            display: flex;
            justify-content: space-between;
        }

        .item-bottom span:nth-child(1) {
            color: #828282;
        }

        .item-bottom {
            padding: 4.27rem;
        }

        .group-size-detail:not(:last-child) {
            padding-bottom: 3.2rem;
            border-bottom: 1px solid #F1F1F1;
            margin-bottom: 3.2rem;
        }

        .item-bottom span:nth-child(1) {
            display: block;
        }

        .tour-prices-info-item:not(:first-child) {
            margin-top: 8rem;
            padding-bottom: 8rem;
        }

        .tour-prices-info-item:first-child {
            padding-top: 8rem;
            padding-bottom: 8rem;
        }

        .bike-info-gallery-pictures {
            width: 100%;
        }

        .bike-info-gallery-vid {
            width: 100%;
            order: 3;
        }

        .bike-info {
            width: 100%;
            height: 100vh;
            padding: 0;
            padding-top: 16.8rem;
            padding-bottom: 5.04rem;
        }

        .bike-info .section-title {
            font-size: 5.33333rem;
            letter-spacing: 0.01333rem;
            padding: 0 4.27rem;
        }

        .bike-info-gallery {
            margin-top: 4.27rem;
        }

        .bikeGallerySwiper {
            height: 62.08427rem;
        }

        .bike-thumb-container {
            height: 20.46347rem;
        }

        .bike-info-gallery-vid iframe {
            height: 56.40773rem;
        }

        .bikes-specifications {
            margin-top: 5.33rem;
            padding: 0 4.27rem;
        }

        .bikes-specifications ul {
            width: 100%;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            border: 0px;
        }

        .bikes-specifications li:not(:nth-child(2)) {
            border-top: 1px solid #F1F1F1;
        }

        .bikes-specifications li::before {
            width: 4.26667rem;
            height: 4.26667rem;
            margin-right: 2.13rem;
        }

        .bikes-specifications li span:nth-child(1) {
            font-size: 3.73333rem;
            letter-spacing: 0.03733rem;
        }

        .bikes-specifications li span:nth-child(2) {
            font-size: 3.73333rem;
            letter-spacing: 0.03733rem;
        }

        .bikes-specifications li:nth-child(1) {
            order: 4;
            width: 50%;
        }

        .bikes-specifications li:nth-child(3) {
            order: 5;
            width: 50%;
        }

        .bikes-specifications li:nth-child(4) {
            order: 2;
        }

        .bikes-specifications li:nth-child(5) {
            order: 6;
            width: 50%;
            padding-bottom: 0;
        }

        .bikes-specifications li:nth-child(6) {
            order: 3;
        }

        .bikes-specifications li:nth-child(7) {
            order: 7;
            width: 50%;
            padding-bottom: 0;
        }

        .bikes-specifications li>div {
            display: flex;
            flex-direction: column;
        }

        .bikes-specifications li {
            align-items: start;
        }

        .bikes-specifications li {
            padding: 3.2rem 0;
        }

        .contact-bike {
            width: 91.733333rem;
            height: 14.933333rem;
            margin: 0 auto;
            margin-top: 4.27rem;
            order: 4;
            background: #F96515;
        }

        .contact-bike svg {
            width: 5.33333rem;
            margin-left: 2.13rem;
        }

        .bikeGallerySwiper .swiper-button-next,
        .bikeGallerySwiper .swiper-button-prev {
            width: 10rem;
            height: 10rem;
        }

        .bikeGallerySwiper .swiper-button-next svg,
        .bikeGallerySwiper .swiper-button-prev svg {
            width: 5rem;
        }

        .bike-info-gallery-vid {
            margin-top: 6.25rem;
        }

        .bikes-specifications-title {
            color: #262626;
            font-size: 4.26667rem;
            letter-spacing: 0.05333rem;
            display: block;
        }

        .bike-popup-close {
            width: 11.73333rem;
            height: 11.73333rem;

        }
    }

    #video-banner>div {
        width: 80vw;
        height: 80vh;
    }

    @media screen and (max-width: 767px) {
        #video-banner>div {
            height: 26vh;
        }

        #video-banner>div .close {
            width: 4.5rem;
            height: 4.5rem;
            right: 5.5rem;
        }

        #video-banner>div>.close>img {
            width: 2.5rem;
            height: 2.5rem
        }
    }
</style>
<section id="tourDetail_banner" class="banner-trigger">
    <div class="tour-infomation">
        <!---------------------------------------------------------------- Infomation Left--------------------------------------------------------- -->
        <div class="infomation-left">
            <?php
            $taxonomy = "callendar";
            $term = "yes";
            if (has_term($term, $taxonomy)) { ?>
                <div class="info-date">
                    <div class="info_departure_date">
                        <span>Departure date:</span>
                        <span><?php echo get_field('time'); ?></span>
                        <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/box-cl.svg" alt="box">
                    </div>
                    <div class="info_end_date">
                        <span>End date:</span>
                        <span><?php echo get_field('time_back'); ?></span>
                        <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/box-cl.svg" alt="box">
                    </div>
                </div>
            <?php } ?>
            <h2><?php the_title(); ?></h2>
            <!--             <div class="info-detail">
                <img src="/wp-content/uploads/2024/01/icon3.svg" alt="icon">
                <span>Duration:</span>
                <span><?php echo esc_html(get_field('duration')); ?></span>
            </div> -->
            <!--             <div class="info-detail">
                <img src="/wp-content/uploads/2024/01/icon2.svg" alt="icon">
                <span>Tour Level:</span>
                <span><?php echo esc_html(get_field('tour_level')); ?></span>
            </div> -->
            <!--             <div class="info-detail">
                <img src="/wp-content/uploads/2024/01/icon1.svg" alt="icon">
                <span>Destination:</span>
                <span><?php echo esc_html(get_field('short_destination')); ?></span>
                <div class="icon-open-popup">
                    <img src="/wp-content/uploads/2024/01/Show.svg" alt="eye">
                    <div class="popUp-about-tour">
                        <span>
                            Destination
                        </span>
                        <div class="line">
                            <svg xmlns="http://www.w3.org/2000/svg" width="5" height="3" viewBox="0 0 5 3" fill="none">
                                <ellipse cx="2.21293" cy="1.5" rx="2.21293" ry="1.5" fill="#262626" />
                            </svg>
                            <div></div>
                        </div>
                        <div class="destination">
                            <?php
                            $rows = get_field('destination');
                            foreach ($rows as $row) { ?>
                                <li><?php echo ($row['title']); ?></li><?php } ?>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>

        <!---------------------------------------------------------------- Infomation right--------------------------------------------------------- -->
        <?php
        $rows = get_field('tour_price');
        ?>
        <div class="infomation-right">
            <span>From</span>
            <span><?php echo $rows ? $rows : "1000" ?>$ / Day</span>

            <?php
            $taxonomy = "callendar";
            $term = "yes";

            if (has_term($term, $taxonomy)) {
            ?>
                <div>
                    <div class="play-icon">
                        <img src="/wp-content/uploads/2024/01/Play.svg" alt="play">
                    </div>
                    <div class="button-join book-with-tour-detail">
                        <span>
                            JOIN THIS TOUR
                        </span>
                        <span>
                            (5 SLOTS LEFT)
                        </span>
                    </div>
                </div>
            <?php
            } else {
            ?>
                <div>
                    <div class="play-icon">
                        <img src="/wp-content/uploads/2024/01/Play.svg" alt="play">
                    </div>
                    <div class="book-now book-with-tour-detail">
                        <span>book now</span>
                    </div>
                </div>
            <?php
            }
            ?>


        </div>
    </div>
    <!------------------------------------------------------------------ slide image-------------------------------------------------------------- -->
    <div class="slide-banner">
        <div class="overlay_slide_banner">

        </div>
        <div class="play-icon">
            <img src="/wp-content/uploads/2024/01/Play.svg" alt="play">
        </div>
        <div class="swiper banner-swiper-slide">
            <div class="swiper-wrapper">

                <?php
                $images = get_field('gallery');
                if ($images) {
                    foreach ($images as $image) { ?>
                        <div class="swiper-slide">
                            <img src="<?php echo $image; ?>" alt="">
                        </div>
                <?php }
                } ?>
            </div>

            <div class="swiper-button-next-custom">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <div class="swiper-button-prev-custom">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
        </div>
    </div>

    <!-- ---------------------------------------------------------------- slide thumb----------------------------------------------------------------  -->

    <div class="slideThumb">
        <div class="other-image">
            <?php the_post_thumbnail() ?>
            <!-- <img src="/wp-content/uploads/2024/01/slide1.png" alt="img"> -->
            <div class="other-image-overlay">
                <span></span>
                <img src="/wp-content/uploads/2024/01/iconIm.svg" alt="icon">
            </div>
        </div>

        <div class="slide-image-thumb">
            <div class="overlay-change-thumb"></div>
            <div class="swiper swiperThumb">
                <div class="swiper-wrapper">
                    <?php
                    $images = get_field('gallery');
                    if ($images) {
                        foreach ($images as $image) { ?>
                            <div class="swiper-slide"><img src="<?php echo $image; ?>" alt=""></div><?php }
                                                                                            } ?>

                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>
</section>



<!-- Popup Video -->
<div id="video-banner">
    <!--     <iframe src="https://www.youtube.com/embed/<?php echo get_field('videoid'); ?>?showinfo=0&autohide=1&modestbranding=1&frameborder=0&autoplay=1&mute=1&enablejsapi=1&listType=playlist&rel=0" allow="encrypted-media;"></iframe> -->
    <div>
        <div class="youtube-video" data-video-id="<?php echo get_field('videoid'); ?>" data-src="https://www.youtube.com/embed/<?php echo get_field('videoid'); ?>?autoplay=1&loop=1&playlist=<?php echo get_field('videoid'); ?>">
        </div>
        <div class="close">
            <img src="/wp-content/uploads/2024/01/Close_btn.svg" alt="close">
        </div>
    </div>
</div>

<!-- ----Overview -- -->

<section id="overview">
    <div class="overview-tourDetail">
        <div class="text-overview">
            <span>
                <a href="/">
                    Vietnam Motorbike Tour Expert
                </a>
            </span>
            <!--       <span>All tours</span> -->
            <span>/</span>
            <span><?php the_title(); ?></span>
        </div>
        <!-- Danh mục Mobile -->
        <div class="category-mobile">
            <div class="category-name">
                <span class="active">Overview</span>
                <span class="">Intinerary</span>
                <span class="">Tour details</span>
                <span class="">Tour prices</span>
                <span class="">Important notes</span>
                <span class="">INCLUDED</span>
                <span class="">BOOKING CONDITIONS</span>
            </div>

            <div class="info-tour-mobile">
                <h3><?php the_title(); ?></h3>
                <div class="about-mobile">
                    <?php
                    $taxonomy = "callendar";
                    $term = "yes";
                    if (has_term($term, $taxonomy)) { ?>
                        <div>
                            <div class="departure-date-mb">
                                <span>Departure date:</span>
                                <span><?php echo get_field('time'); ?></span>
                            </div>

                            <div class="end-date-mb">
                                <span>End date:</span>
                                <span><?php echo get_field('time_back'); ?></span>
                            </div>
                        </div>
                    <?php } ?>


                    <div>
                        <div class="price-mb">
                            <?php
                            $rows = get_field('tour_price');
                            ?>
                            <span>From</span>
                            <span>$<?php if ($rows) {
                                        echo $rows;
                                    } ?> / Day</span>
                        </div>
                        <div class="btn-join-mb">
                            <span>BOOK NOW</span>
                        </div>
                    </div>
                </div>

                <div class="duration-mb">
                    <img src="/wp-content/uploads/2024/01/calendar.svg" alt="calendar">
                    <span>Durations:</span>
                    <span><?php echo esc_html(get_field('duration')); ?></span>
                </div>

                <div class="tour-level-mb">
                    <img src="/wp-content/uploads/2024/01/ROAD.svg" alt="road">
                    <span>Tour Level:</span>
                    <span><?php echo esc_html(get_field('tour_level')); ?></span>
                </div>

                <div class="destination-mb">
                    <div>
                        <img src="/wp-content/uploads/2024/01/location.svg" alt="road">
                        <span>Destination:</span>
                    </div>


                    <div class="list-destination-mb">
                        <?php
                        $rows = get_field('destination');
                        if ($rows) {
                            foreach ($rows as $row) {
                                echo '<li class="item">' . $row['title'] . '</li>';
                            }
                        }
                        ?>
                    </div>

                </div>
            </div>
        </div>
        <div class="overview-infomation">
            <div class="overview-left">
                <div>
                    <img src="/wp-content/uploads/2024/01/bike.svg" alt="">
                    <span>Highlight:</span>
                </div>
                <div class="hightlight-info">
                    <?php
                    $highlights = get_field('highlight');
                    if ($highlights) {
                        foreach ($highlights as $tour) {
                    ?>
                            <p>
                                <?php echo ($tour['content']); ?>
                            </p>
                        <?php }
                    } else {
                        ?>
                        <p>- Off the beaten track</p>
                        <p>- Motobike tour with local driver</p>
                        <p>- Meeting more friend long life</p>
                        <p>- Try Vietnam cuisine</p>
                        <p>- Meditation/ swimming on waterfall</p>
                        <p>- Family Dinner and more</p>
                    <?php
                    } ?>
                </div>
                <?php
                $taxonomy = "callendar";
                $term = "yes";

                if (has_term($term, $taxonomy)) {
                ?>
                    <div class="date_info_left">
                        <div>
                            <div>
                                <img src="/wp-content/uploads/2024/01/bike.svg" alt="">
                                <span>Departure date:</span>
                            </div>
                            <span><?php echo get_field('time'); ?></span>
                        </div>
                        <div>
                            <div>
                                <img src="/wp-content/uploads/2024/01/bike.svg" alt="">
                                <span>End date:</span>
                            </div>
                            <span><?php echo get_field('time_back'); ?></span>
                        </div>
                    </div>
                <?php
                } else {
                ?>
                <?php
                }
                ?>
            </div>

            <div class="seperate"></div>

            <div class="overview-right">
                <div class="overview-right-top">
                    <div>
                        <img src="/wp-content/uploads/2024/01/bike.svg" alt="">
                        <span>Destination:</span>
                    </div>
                    <p>
                        <?php
                        $rows = get_field('destination');
                        if ($rows) {
                            foreach ($rows as $row) {
                                echo trim($row['title']) . " - ";
                            }
                        }
                        ?>
                    </p>
                </div>
                <div class="overview-right-bot">
                    <div class="overview-bot-item">
                        <div>
                            <img src="/wp-content/uploads/2024/01/bike.svg" alt="">
                            <span>Pickup from:</span>
                        </div>
                        <p>
                            <?php
                            $pickup_from = get_field('pickup_from');
                            echo !empty($pickup_from) ? esc_html($pickup_from) : 'Hanoi, Airport or any hotel in Ha Noi city';
                            ?>
                        </p>

                    </div>
                    <div class="seperate"></div>
                    <div class="overview-bot-item">
                        <div>
                            <img src="/wp-content/uploads/2024/01/bike.svg" alt="">
                            <span>Motor type:</span>
                        </div>
                        <?php
                        $featured_posts = get_field('motor');
                        if ($featured_posts) {
                            foreach ($featured_posts as $featured_post) { ?>
                                <p><?php echo $featured_post->post_title; ?></p>
                                            <?php }
                                    } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="overview-tour">
            <h1>OVERVIEW OF TOUR</h1>
            <p class="description-tour">
                <?php if (get_field('short_description')) {
                    echo esc_html(get_field('short_description'));
                }  ?>
            </p>
        </div>
    </div>


</section>


<!-- Intinerary Start -->
<section id="intinery">
    <h2>
        <span>INTINERARY</span>
        <span>(<?php if (get_field('duration')) {
                    echo esc_html(get_field('duration'));
                } ?>)</span>
    </h2>

    <!-- --------------map------------ -->

    <div class="map-location">
        <!-- slide left -->
        <div class="slide-tour-day">
            <div class="swiper swiper_tour_day">
                <div class="swiper-wrapper">
                    <?php
                    $rowTours = get_field('tour_details');
                    if ($rowTours) {
                        foreach ($rowTours as $tour) {
                    ?>
                            <div class="swiper-slide" data-map="<?php echo ($tour['map']); ?>">
                                <img src="<?php echo ($tour['background']); ?>" alt="img">
                                <div class="content-day">
                                    <span><?php echo ($tour['time']); ?>:</span>
                                    <span><?php echo ($tour['start_location']); ?> -
                                        <?php echo ($tour['end_location']); ?></span>
                                    <span>(<?php echo ($tour['distance']); ?>km)</span>
                                </div>
                                <div class="overlayDay"></div>
                            </div>
                    <?php }
                    } ?>
                </div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-next-day-custom">
                <img src="/wp-content/uploads/2024/01/Arrow_right.svg" alt="">
            </div>
            <div class="swiper-prev-day-custom">
                <img src="/wp-content/uploads/2024/01/Arrow_left.svg" alt="">
            </div>
        </div>

        <!-- iframe gg map -->
        <iframe src="<?php echo ($tour['map']); ?>" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>

</section>
<!-- Sntinerary End -->

<!-- Tour Deatail Start -->
<section id="tour_Details">
    <!-- title -->
    <div class="title-tour-detail">
        <h2>TOUR DETAILS</h2>
        <div class="expand-all">
            <span>Expand all</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                <path d="M19 9.92188L12 16.9219L5 9.92188" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
        <div class="collapseAll2">
            <span>Collapse all</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                <path d="M19 9.92188L12 16.9219L5 9.92188" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
    </div>

    <!-- Days -->
    <?php
    $rowToursDay = get_field('tour_details');
    if ($rowToursDay) {
        foreach ($rowToursDay as $tour) {
    ?>
            <div class="tour_Details_day">
                <div class="title-day">
                    <h3>
                        <span><?php echo ($tour['time']); ?>:</span> <span><?php echo ($tour['start_location']); ?> -
                            <?php echo ($tour['end_location']); ?> (<?php echo ($tour['distance']); ?>km)</span>
                    </h3>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                        <path d="M18 12.9219L6 12.9219" stroke="#6A6A6A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M3.58631 13.7788C5.36575 15.5478 8.46904 17.9999 11.9997 17.9999C15.5303 17.9999 18.6331 15.5478 20.4125 13.7788C20.8818 13.3123 21.1172 13.0782 21.2667 12.6201C21.3733 12.2933 21.3733 11.7067 21.2667 11.3799C21.1172 10.9218 20.8818 10.6877 20.4125 10.2211C18.633 8.45208 15.5303 6 11.9997 6C8.46904 6 5.36575 8.45208 3.58631 10.2211C3.11665 10.688 2.8818 10.9216 2.73231 11.3799C2.62569 11.7067 2.62569 12.2933 2.73231 12.6201C2.8818 13.0784 3.11665 13.3119 3.58631 13.7788Z" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M9.99951 12C9.99951 13.1046 10.8949 14 11.9995 14C13.1041 14 13.9995 13.1046 13.9995 12C13.9995 10.8954 13.1041 10 11.9995 10C10.8949 10 9.99951 10.8954 9.99951 12Z" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>

                <div class="detail-day">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="261" viewBox="0 0 16 261" fill="none">
                        <path d="M7.29288 260.629C7.68341 261.02 8.31657 261.02 8.7071 260.629L15.0711 254.265C15.4616 253.874 15.4616 253.241 15.0711 252.851C14.6805 252.46 14.0474 252.46 13.6568 252.851L7.99999 258.508L2.34313 252.851C1.95261 252.46 1.31945 252.46 0.928921 252.851C0.538397 253.241 0.538397 253.874 0.928921 254.265L7.29288 260.629ZM7 0.921875L7 3.41226L9 3.41226L9 0.921875L7 0.921875ZM7 8.39303L7 13.3738L9 13.3738L9 8.39303L7 8.39303ZM7 18.3546L7 23.3353L9 23.3353L9 18.3546L7 18.3546ZM7 28.3161L7 33.2969L9 33.2969L9 28.3161L7 28.3161ZM7 38.2776L7 43.2584L9 43.2584L9 38.2776L7 38.2776ZM7 48.2392L7 53.22L9 53.22L9 48.2392L7 48.2392ZM7 58.2007L7 63.1815L9 63.1815L9 58.2007L7 58.2007ZM7 68.1623L7 73.143L9 73.143L9 68.1623L7 68.1623ZM7 78.1238L7 83.1046L9 83.1046L9 78.1238L7 78.1238ZM7 88.0853L7 93.0661L9 93.0661L9 88.0853L7 88.0853ZM7 98.0469L7 103.028L9 103.028L9 98.0469L7 98.0469ZM7 108.008L7 112.989L9 112.989L9 108.008L7 108.008ZM6.99999 117.97L6.99999 122.951L8.99999 122.951L8.99999 117.97L6.99999 117.97ZM6.99999 127.931L6.99999 132.912L8.99999 132.912L8.99999 127.931L6.99999 127.931ZM6.99999 137.893L6.99999 142.874L8.99999 142.874L8.99999 137.893L6.99999 137.893ZM6.99999 147.855L6.99999 152.835L8.99999 152.835L8.99999 147.855L6.99999 147.855ZM6.99999 157.816L6.99999 162.797L8.99999 162.797L8.99999 157.816L6.99999 157.816ZM6.99999 167.778L6.99999 172.758L8.99999 172.758L8.99999 167.778L6.99999 167.778ZM6.99999 177.739L6.99999 182.72L8.99999 182.72L8.99999 177.739L6.99999 177.739ZM6.99999 187.701L6.99999 192.682L8.99999 192.682L8.99999 187.701L6.99999 187.701ZM6.99999 197.662L6.99999 202.643L8.99999 202.643L8.99999 197.662L6.99999 197.662ZM6.99999 207.624L6.99999 212.605L8.99999 212.605L8.99999 207.624L6.99999 207.624ZM6.99999 217.585L6.99999 222.566L8.99999 222.566L8.99999 217.585L6.99999 217.585ZM6.99999 227.547L6.99999 232.528L8.99999 232.528L8.99999 227.547L6.99999 227.547ZM6.99999 237.508L6.99999 242.489L8.99999 242.489L8.99999 237.508L6.99999 237.508ZM6.99999 247.47L6.99999 252.451L8.99999 252.451L8.99999 247.47L6.99999 247.47ZM6.99999 257.432L6.99999 259.922L8.99999 259.922L8.99999 257.432L6.99999 257.432Z" fill="#262626" />
                    </svg>
                    <div>
                        <?php echo ($tour['description']); ?>
                        <div class="overlay-text"></div>
                    </div>
                    <div class="slide-day">
                        <div class="swiper swiper-slide-day3">
                            <div class="swiper-wrapper">



                                <?php
                                $imageTours = $tour['slider'];
                                if ($imageTours) {
                                    foreach ($imageTours as $tour) {
                                ?>
                                        <div class="swiper-slide">
                                            <img src="<?php echo $tour['url']; ?>" alt="">
                                        </div>
                                                    <?php }
                                            } ?>

                            </div>
                            <div class="tour_detail-nextDay3">
                                <img src="/wp-content/uploads/2024/01/Arrow_dt1.svg" alt="">
                            </div>
                            <div class="tour_detail-prevDay3">
                                <img src="/wp-content/uploads/2024/01/Arrow_dt1.svg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <?php }
    } ?>
    <div class="box-collapse">
        <div></div>
        <div class="collapseAll">
            <span>Collapse all</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                <path d="M19 9.92188L12 16.9219L5 9.92188" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
        <div class="expand-all2">
            <span>Expand all</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                <path d="M19 9.92188L12 16.9219L5 9.92188" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
    </div>


</section>
<!-- Tour Deatail End -->


<!-- About Tour Detail Start -->

<section id="about-tour-detail">
    <!-- tour price -->
    <div class="tour-price">
        <div class="title">
            <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/WALLET-2.svg" alt="wallet">
            <span>TOUR PRICE</span>
        </div>
        <div class="tour-prices-bikes-table-list">
            <div class="tour-prices-bikes-table-heading">
                <div class="heading-table-top">
                    <span>Our bikes</span>
                    <span>Group size
                        (USD/day/rider)</span>
                </div>
                <div class="heading-table-bottom">
                    <span>1 rider</span>
                    <span>2 rider</span>
                    <span>3 rider</span>
                    <span>>3 rider</span>
                </div>
            </div>
            <?php
            $args_my_query = array(
                "post_type" => "motor",
                'post_status' => 'publish',
                'posts_per_page' => 3,
                'orderby' => 'date',
                'order' => 'DESC',
            );
            $my_query_bike = new WP_Query($args_my_query);
            if ($my_query_bike->have_posts()) : ?>
                <?php while ($my_query_bike->have_posts()) :
                    $my_query_bike->the_post();
                    $capacity = get_field('capicity');
                    $price = get_field('price');


                ?>
                    <div class="tour-prices-bikes-table-item">
                        <div class="item-top">
                            <div class="item-top-name">
                                <span><?php the_title() ?></span>
                                <button>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                                        <path d="M3.13753 12.0565C4.69454 13.6044 7.40992 15.7499 10.4992 15.7499C13.5886 15.7499 16.3034 13.6044 17.8604 12.0565C18.2711 11.6482 18.4771 11.4434 18.6078 11.0426C18.7011 10.7566 18.7011 10.2434 18.6078 9.95741C18.4771 9.55658 18.2711 9.35174 17.8604 8.94347C16.3034 7.39557 13.5886 5.25 10.4992 5.25C7.40992 5.25 4.69454 7.39557 3.13753 8.94347C2.72658 9.35202 2.52108 9.55644 2.39028 9.95741C2.29699 10.2434 2.29699 10.7566 2.39028 11.0426C2.52108 11.4436 2.72658 11.6479 3.13753 12.0565Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M8.74908 10.5C8.74908 11.4665 9.53259 12.25 10.4991 12.25C11.4656 12.25 12.2491 11.4665 12.2491 10.5C12.2491 9.5335 11.4656 8.75 10.4991 8.75C9.53259 8.75 8.74908 9.5335 8.74908 10.5Z" stroke="#262626" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                            <div class="item-top-img">
                                <img loading="lazy" src="<?php the_post_thumbnail_url() ?>" alt="">
                            </div>
                            <div class="item-hover-details">
                                Details
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="24" viewBox="0 0 25 24" fill="none">
                                    <path d="M21.5 12L16.5 7M21.5 12L16.5 17M21.5 12H3.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                        <div class="item-bottom">
                            <div class="group-size-detail">
                                <span> 1 rider </span>
                                <span>$<?php echo $price['one_rider']; ?>/Day</span>
                            </div>
                            <div class="group-size-detail">
                                <span> 2 rider </span>
                                <span>$<?php echo $price['two_rider']; ?>/Day</span>
                            </div>
                            <div class="group-size-detail">
                                <span> 3 rider </span>
                                <span>$<?php echo $price['three_rider']; ?>/Day</span>
                            </div>
                            <div class="group-size-detail">
                                <span> > 3 rider </span>
                                <span>$<?php echo $price['more_than_three_rider']; ?>/Day</span>
                            </div>
                        </div>
                    </div>

                <?php
                endwhile;
                wp_reset_postdata(); ?>
            <?php else : ?>
                <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
            <?php endif;
            ?>
            <div class="bike-popup">
                <div class="bike-popup-overlay"></div>
                <?php
                $args_my_query = array(
                    "post_type" => "motor",
                    'post_status' => 'publish',
                    'posts_per_page' => 3,
                    'orderby' => 'date',
                    'order' => 'DESC',
                );
                $my_query_bike = new WP_Query($args_my_query);
                if ($my_query_bike->have_posts()) : ?>
                    <?php while ($my_query_bike->have_posts()) :
                        $my_query_bike->the_post();
                        $vehicle = get_field('vehicle_infor_item');
                        $price = get_field('price');
                    ?>

                        <div class="bike-info">
                            <div class="bike-popup-close">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                    <path d="M19.25 19.25L11 11M11 11L2.75 2.75M11 11L19.25 2.75M11 11L2.75 19.25" stroke="white" stroke-width="1.83333" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <h2 class="section-title"> <?php the_title() ?> </h2>
                            <div class="bike-info-gallery">
                                <div class="bike-info-gallery-vid">
                                    <!--                                     <iframe width="560" height="315" src="<?php echo get_field('link'); ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen=""></iframe> -->
                                    <div class="youtube-video" data-video-id="<?php echo get_field('videoid'); ?>" data-src="https://www.youtube.com/embed/<?php echo get_field('videoid'); ?>?autoplay=1&loop=1&playlist=<?php echo get_field('videoid'); ?>">
                                        <!-- Placeholder content or thumbnail image -->
                                        <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Rectangle-34625053.png" alt="Video Thumbnail">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="61" height="43" viewBox="0 0 61 43" fill="none">
                                            <rect x="19.4062" y="11.2148" width="21.5991" height="21.5991" fill="white" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M50.844 42.4282H9.69809C4.42 42.4282 0.101562 38.0925 0.101562 32.7932V10.3352C0.101562 5.03594 4.42 0.700195 9.69809 0.700195H50.844C56.1221 0.700195 60.4405 5.03594 60.4405 10.3352V32.7932C60.4405 38.0925 56.1221 42.4282 50.844 42.4282ZM23.388 13.3537V31.1748L38.9864 22.1146L23.388 13.3537Z" fill="#E43535" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="bike-info-gallery-pictures">
                                    <div class="swiper bikeGallerySwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                                        <div class="swiper-wrapper" id="swiper-wrapper-712f3e2ca74dbdac" aria-live="polite">
                                            <?php
                                            $rows = get_field('gallery');
                                            if ($rows) {
                                                foreach ($rows as $row) { ?>
                                                    <div class="swiper-slide swiper-slide-active" role="group" aria-label="1 / 10" style="width: 348px; margin-right: 10px;">
                                                        <img loading="lazy" src="<?php echo $row; ?>">
                                                    </div>
                                            <?php   }
                                            }
                                            ?>


                                        </div>
                                        <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-712f3e2ca74dbdac" aria-disabled="false">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M21 12L16 7M21 12L16 17M21 12H3" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </div>
                                        <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-712f3e2ca74dbdac" aria-disabled="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M3 12L8 7M3 12L8 17M3 12H21" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </div>
                                        <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                                    </div>
                                    <div class="bike-thumb-container">
                                        <div class="swiper bikeThumbSwiper swiper-initialized swiper-horizontal swiper-free-mode swiper-watch-progress swiper-backface-hidden swiper-thumbs">
                                            <div class="swiper-wrapper" id="swiper-wrapper-4fa7cd6cdf4c55bf" aria-live="polite" style="transform: translate3d(0px, 0px, 0px);">
                                                <?php
                                                $rows = get_field('gallery');
                                                if ($rows) {
                                                    foreach ($rows as $row) { ?>
                                                        <div class="swiper-slide swiper-slide-active" role="group" aria-label="1 / 10" style="width: 348px; margin-right: 10px;">
                                                            <img loading="lazy" src="<?php echo $row; ?>">
                                                        </div>
                                                <?php   }
                                                }
                                                ?>
                                            </div>
                                            <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bikes-specifications">
                                    <h3 class="bikes-specifications-title">HIGHLIGHT:</h3>
                                    <ul>
                                        <li>
                                            <div>
                                                <span> Capicity: </span>
                                                <span> <?php echo $vehicle['capicity']; ?> </span>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <span> Engine Type: </span>
                                                <span> <?php echo $vehicle['engine_type']; ?> </span>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <span> Max Power: </span>
                                                <span> <?php echo $vehicle['max_power']; ?> </span>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <span> Front suspension: </span>
                                                <span> <?php echo $vehicle['front_suspension']; ?> </span>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <span> Kerb weight: </span>
                                                <span> <?php echo $vehicle['kerb_weight']; ?> </span>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <span> Rear suspension: </span>
                                                <span> <?php echo $vehicle['rear_suspension']; ?> </span>
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <span> Seat height: </span>
                                                <span> <?php echo $vehicle['seat_height']; ?> </span>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <button class="contact-bike btn-global">
                                    <a href="/contact-us">
                                        Contact us
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path d="M7.91872 3.54768C7.66561 2.91492 7.05276 2.5 6.37126 2.5H4.07895C3.20692 2.5 2.5 3.20675 2.5 4.07878C2.5 11.491 8.50898 17.5 15.9212 17.5C16.7933 17.5 17.5 16.793 17.5 15.921L17.5004 13.6283C17.5004 12.9468 17.0856 12.334 16.4528 12.0809L14.2558 11.2024C13.6874 10.9751 13.0402 11.0774 12.57 11.4693L12.0029 11.9422C11.3407 12.4941 10.3664 12.4502 9.75683 11.8407L8.16018 10.2425C7.55065 9.63302 7.50561 8.65945 8.05745 7.99724L8.53027 7.43025C8.92218 6.95996 9.02541 6.31263 8.79805 5.74424L7.91872 3.54768Z" fill="white"></path>
                                        </svg>
                                    </a>
                                </button>
                            </div>
                        </div>

                    <?php
                    endwhile;
                    wp_reset_postdata(); ?>
                <?php else : ?>
                    <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
                <?php endif;
                ?>

            </div>
        </div>
    </div>
    <!-- important-notes -->
    <div class="important-notes">
        <div class="title">
            <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Group-7.svg" alt="icon">
            <span>IMPORTANT NOTES</span>
        </div>
        <ul>
            <li>We can tailor a tour to your preferences and desired dates. Just share your expectations with us, and we
                will create your private tour</li>
            <li>The tour price does not include support vehicle, air tickets, or airport pick-up/drop-off… but we can
                arrange these services for an additional cost if needed</li>
            <li>We do have other bigger bikes for your tours, Please contact us for more detail</li>
        </ul>

        <ul>
            <li>We can tailor a tour to your preferences and desired dates. Just share your expectations with us, and we
                will create your private tour</li>
            <li>The tour price does not include support vehicle, air tickets, or airport pick-up/drop-off… but we can
                arrange these services for an additional cost if needed</li>
            <li>The tour price can be changed depending on the low/high tourist season or other special requests, Please
                contact us to get the right price for your tour</li>
        </ul>
    </div>
    <!-- what-include -->
    <div class="what-include">
        <div class="title">
            <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Group-1-1.svg" alt="icon">
            <span>WHAT’S INCLUDED</span>
        </div>
        <ul>
            <li>Experienced English-speaking tour guides (+ mechanic)</li>
            <li>Quality Honda XR150L/CRF250L/CRF300L or other bikes with all fuel</li>
            <li>Quality Helmets/Gloves/Knee, elbow pads/Rain jackets/pants</li>
            <li>All meals on tour (All breakfasts, lunches, and dinners with local Vietnamese food)</li>
            <li>All accommodation on tour (twin share room in a hotel or stay at a homestay as mentioned in itinerary)
            </li>
            <li>Boat rides on lakes or crossing rivers as mentioned in the itinerary</li>
        </ul>
        <ul>
            <li>All entrance fees / Permits</li>
            <li>Hotel pick up/drop off before and after the tour</li>
            <li>Quality video of the trip</li>
            <li>Souvenirs from our team (Café Cup, Cap…)</li>
            <li>Tour price excludes:</li>
            <li>Medical insurance</li>
            <li>Bike damages</li>
            <li>Personal expense</li>
            <li>Drinks/Tips</li>
        </ul>
    </div>
    <!-- booking-condition -->
    <div class="booking-condition">
        <div class="title">
            <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Group-2-1.svg" alt="icon">
            <span>BOOKING CONDITIONS</span>
        </div>

        <div class="text-content-center">
            <div class="text-center-item">
                <div>
                    <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Group-3.svg" alt="icon">
                    <span>Reservation Process:</span>
                </div>
                <p class="desc">
                    Your booking is confirmed upon receipt of the deposit. To secure your reservation, we request a
                    small deposit, typically ranging from 10% to 30% of the total tour cost.
                </p>
            </div>

            <div class="text-center-item">
                <div>
                    <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Group-4.svg" alt="icon">
                    <span>Payment Policies:</span>
                </div>
                <p class="desc">
                    When you’re ready to book a tour, we will send you a secure payment link, allowing you to pay the
                    required deposit using your credit cards (3,5% will be surcharged for the bank service fee).
                </p>
                <p class="desc">
                    The balance will be paid in full at our shop just before starting the tour. You can pay in cash (USD
                    or Euro) or by credit card (3,5% will be surcharged for the bank fee if you pay by credit card).
                </p>
            </div>

            <div class="text-center-item">
                <div>
                    <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Group-5-1.svg" alt="icon">
                    <span>Age Limitation and License Requirements:</span>
                </div>
                <p class="desc">
                    Although we do not have a specific age limit or license requirement, Vietnam Motorbike Tour Expert
                    do require all participants to be in good health, physically fit, and capable of riding a motorbike.
                </p>
            </div>

            <div class="text-center-item">
                <div>
                    <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/CAR.svg" alt="icon">
                    <span>Seasonal car prices:</span>
                </div>
                <p class="desc">
                    The tour price can be changed depending on the low/high tourist season or other special requests,
                    Please contact us to get the right price for your tour.
                </p>
            </div>
        </div>

        <div class="text-content-left">
            <div class="title">
                <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/REFUND-1.svg" alt="icon">
                <span>Cancellation and Refund Policy:</span>
            </div>
            <ul>
                <li>The deposit was not refundable but you can postpone the booking to another time.</li>
                <li>No refunds in case of bad weather conditions and customers’ reasons. Tour may be delayed by adverse
                    weather conditions, but we take no responsibility in case of tour cancellation</li>
                <li>If your bike has a technical brake down, we will replace it with the same type of bike and our
                    guide/mechanic will attempt to fix your bike within a day. For technical reasons, your tour may be
                    shortened, You will get a refund for the day you can’t finish</li>
                <li>If you need to cancel your booking, you have the option to postpone to another time or transfer it
                    to another person. Please note that you will be responsible for any associated administration costs,
                    and it is your responsibility to ensure that your nominee pays the full amount</li>
            </ul>
        </div>
    </div>
</section>

<!-- About Tour Detail End -->

<!-- Video, book start -->

<section id="videoInfo">
    <img class="background" src="/wp-content/uploads/2024/01/background.png" alt="background">
    <!--   <div class="video">
    <img class="bg-overlay" src="/wp-content/uploads/2024/01/videoImg.png" alt="overlay">
    <img class="play-icon" src="/wp-content/uploads/2024/01/icon_ytb.svg" alt="play">
    <video controls>
      <source src="/wp-content/uploads/2024/01/video.mp4" type="video/mp4">
    </video>
  </div> -->
    <div class="video">
        <!--         <iframe src="<?php echo get_field('videoid'); ?>?showinfo=0&autohide=1&modestbranding=1&frameborder=0&mute=1&enablejsapi=1&listType=playlist&rel=0" allow="encrypted-media;"></iframe> -->
        <div class="youtube-video" data-video-id="<?php echo get_field('videoid'); ?>" data-src="https://www.youtube.com/embed/<?php echo get_field('videoid'); ?>?autoplay=1&loop=1&playlist=<?php echo get_field('videoid'); ?>">
            <!-- Placeholder content or thumbnail image -->
            <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Rectangle-34625053.png" alt="Video Thumbnail">
            <svg xmlns="http://www.w3.org/2000/svg" width="61" height="43" viewBox="0 0 61 43" fill="none">
                <rect x="19.4062" y="11.2148" width="21.5991" height="21.5991" fill="white" />
                <path fill-rule="evenodd" clip-rule="evenodd" d="M50.844 42.4282H9.69809C4.42 42.4282 0.101562 38.0925 0.101562 32.7932V10.3352C0.101562 5.03594 4.42 0.700195 9.69809 0.700195H50.844C56.1221 0.700195 60.4405 5.03594 60.4405 10.3352V32.7932C60.4405 38.0925 56.1221 42.4282 50.844 42.4282ZM23.388 13.3537V31.1748L38.9864 22.1146L23.388 13.3537Z" fill="#E43535" />
            </svg>
        </div>
    </div>
    <div class="book-now book-with-tour-detail">
        <span>BOOK NOW</span>
    </div>
    <div class="call-now">
        <a href="https://api.whatsapp.com/send?phone=84979884588" target="_blank" rel="nofollow">
            <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/02/Frame-1000006709-1.svg" alt="call">
            <span>+84.979884588</span>
        </a>
    </div>
</section>
<!-- Video, book  End -->

<!-- You may alson like -->
<div class="tour-with-this-destination">
    <h2 class="section-title box-container"> TOUR WITH THIS DESTINATION </h2>
    <div class="tour-with-this-destination-slide">
        <div class="swiper tourWithDestinationSwiper">
            <div class="swiper-wrapper">
                <?php foreach (get_list_popular_tour() as $tour) : ?>

                    <?php $image = get_the_post_thumbnail_url($tour->ID); ?>
                    <div class="swiper-slide all-tours-item">
                        <div class="tourList-slide-info">
                            <div class="tourList-slide-info-img">
                                <img src="<?php echo $image; ?>" alt="">
                            </div>
                            <div class="tour-item-price"> From <span>
                                    <?= min_price_tour($tour) ? min_price_tour($tour) : '1000' ?> USD </span> </div>
                            <h3 class="tour-item-title"> <a href="/tour/<?= $tour->post_name; ?>" target="_blank">
                                    <?= $tour->post_title ?> </a> </h3>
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
                            <button class="book-tour-btn-g btn-global book-tour-by-item" data-slug="<?php echo $tour->ID; ?>">
                                <a href="javascript:void(0)">
                                    Book now &nbsp;
                                    <span>+</span>
                                </a>
                            </button>
                            <button class="details-btn btn-global">
                                <a href="/tour/<?= $tour->post_name; ?>">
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
            <?php foreach (get_list_popular_tour() as $tour) : ?>
                <div class="tourList-slide-info-img-hover">
                    <img data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt="" class="info-img-hover-bg"><noscript><img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/bg.jpg" alt="" class="info-img-hover-bg" /></noscript>
                    <div class="info-img-hover-header">
                        <p class="info-img-hover-header-title">
                            <?= $tour->post_title  ?> </p>
                        <div class="info-img-hover-header-price">
                            <span>From</span>
                            <span><?= min_price_tour($tour) ? min_price_tour($tour) : '1000' ?> USD</span>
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
                            <span>?= get_tour_level($tour) ?></span>
                        </div>
                    </div>
                    <div class="info-img-hover-main">
                        <div class="info-img-hover-main-highlight">
                            <div>HIGHLIGHT</div>
                            <!-- 						<?= get_tour_highlight($tour) ?> -->
                            <?php
                            $highlight = get_tour_highlight($tour);
                            if (!empty($highlight)) {
                                echo $highlight;
                            } else {
                            ?>
                                <p>
                                    - Off the beaten track
                                </p>
                                <p>
                                    - Meeting more friend long life
                                </p>
                                <p>
                                    - Meditation/ swimming on waterfall
                                </p>
                                <p>
                                    - Motobike tour with local driver
                                </p>
                                <p>
                                    - Try Vietnam cuisine
                                </p>
                                <p>
                                    - Family Dinner and more
                                </p>
                            <?php
                            }
                            ?>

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
<script src="<?php echo get_theme_file_uri() . '/assets/js/tourPrices.js'; ?>"> </script>

<script>
    // handle iframe
    window.addEventListener("DOMContentLoaded", () => {
        var youtubeVideos = document.querySelectorAll('.youtube-video');
        const btnPlayIf = document.querySelectorAll('.youtube-video svg')
        const close_btn1 = document.querySelector('.infomation-right > div > .play-icon')
        const elementsArray = Array.from(btnPlayIf);
        const close_btn1mb = document.querySelector("#tourDetail_banner .slide-banner .play-icon")
        if (window.innerWidth < 768) {
            elementsArray.unshift(close_btn1mb);
        } else {
            elementsArray.unshift(close_btn1);
        }
        youtubeVideos.forEach(function(video, index) {
            if (elementsArray[index]) {
                elementsArray[index].addEventListener('click', function() {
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
    })


    const imageNumberLeft = document.querySelector(".other-image-overlay span");
    const bannerSlides = document.querySelectorAll(
        ".banner-swiper-slide .swiper-slide"
    );
    if (bannerSlides.length - 10 >= 0) {
        imageNumberLeft.innerText = `+${bannerSlides.length - 10}`;
    }

    // slide banner js
    const overlay_thumb = document.querySelector('.overlay-change-thumb')
    const listSlideThumb = document.querySelectorAll(".swiperThumb .swiper-wrapper > .swiper-slide")
    const slideThumb = document.querySelector(".slideThumb")


    let swiperBanner = new Swiper(".banner-swiper-slide", {
        loop: true,
        navigation: {
            nextEl: ".swiper-button-next-custom",
            prevEl: ".swiper-button-prev-custom",
        },

    });
    swiperBanner.on('slideChange', function() {
        swiperThumb.slideToLoop(swiperBanner.realIndex)
    })

    let swiperThumb = new Swiper(".swiperThumb", {
        loop: true,
        slidesPerView: 2.5,
        breakpoints: {
            768: {
                slidesPerView: 10,
            }
        },
    });

    //  handle change thumb
    let startX
    window.addEventListener('mousedown', (e) => {
        if (e.target.closest(".overlay-change-thumb")) {
            startX = e.pageX
        }
    })
    window.addEventListener("mouseup", (e) => {
        if (e.target.closest(".overlay-change-thumb")) {
            let deltaX = e.pageX - startX
            if (deltaX > 0) {
                swiperThumb.slidePrev()
                swiperBanner.slidePrev()
            } else {
                swiperThumb.slideNext()
                swiperBanner.slideNext()
            }
        }
    })



    // Video JS
    const close_btn = document.querySelector('#video-banner > div .close')
    const video_popup = document.querySelector('#video-banner')
    const video = document.querySelector('#video-banner > video')
    const play_icon = document.querySelector('.infomation-right .play-icon')
    const play_icon_mobile = document.querySelector('.slide-banner .play-icon')
    const listDay = document.querySelectorAll("#intinery .swiper-slide")
    const iframeMap = document.querySelector("#intinery iframe")

    function closeVideo() {
        video_popup.style.opacity = '0'
        video_popup.style.visibility = 'hidden'
        close_btn.style.display = 'none'
        if (video) {
            video.pause()
        }
    }

    function openVideo() {
        video_popup.style.opacity = '1'
        video_popup.style.visibility = 'visible'
        close_btn.style.display = 'flex'
        if (video) {
            video.play()
        }
    }
    close_btn.addEventListener('click', () => {
        closeVideo()
    })
    play_icon.addEventListener('click', () => {
        openVideo()
    })
    play_icon_mobile.addEventListener('click', () => {
        openVideo()
    })

    // slide tour day section (INTENIRY)

    let swiperTourDay = new Swiper(".swiper_tour_day", {

        slidesPerView: 1.7,
        loop: true,
        navigation: {
            nextEl: ".swiper-next-day-custom",
            prevEl: ".swiper-prev-day-custom",
        },
        breakpoints: {
            768: {
                slidesPerView: 3.5,
                direction: "vertical",
                pagination: {
                    el: ".swiper-pagination",
                    type: "progressbar",
                },
            }
        }
    });
    swiperTourDay.on('slideChange', () => {
        iframeMap.src = listLocation[swiperTourDay.realIndex].item
    })
    listDay.forEach((item, index) => {
        item.addEventListener('click', () => {
            swiperTourDay.slideToLoop(index)
            iframeMap.src = listLocation[index].item
        })
    })

    // Tour detail slide
    let swiperSlideDay = new Swiper(".swiper-slide-day", {
        slidesPerView: 1,
        loop: true,
        navigation: {
            nextEl: ".tour_detail-nextDay1",
            prevEl: ".tour_detail-prevDay1",
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
            }
        }
    });
    let swiperSlideDay2 = new Swiper(".swiper-slide-day2", {
        slidesPerView: 1,
        loop: true,
        navigation: {
            nextEl: ".tour_detail-nextDay2",
            prevEl: ".tour_detail-prevDay2",
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
            }
        }
    });

    let swiperSlideDay3 = new Swiper(".swiper-slide-day3", {
        slidesPerView: 1,
        loop: true,
        navigation: {
            nextEl: ".tour_detail-nextDay3",
            prevEl: ".tour_detail-prevDay3",
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
            }
        }
    });

    const imgMapChange = document.querySelector(".about-mte-expert .about-mte-right > img")
    const listMap = [
        "https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/sapaMap.svg",
        "https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/hagiangMap.svg",
        "https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/caobangMap.svg",
        "https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/hanoiMap.svg",
        "https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/hueMap.svg",
        "https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/hoianMap.svg",
        "https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/taynguyenMap.svg",
        "https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/hcmMap.svg",
        "https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/mekongMap.svg",
        "https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/hcmTrailMap.svg"
    ]


    // list map iframe

    const nodeListMap = document.querySelectorAll("#intinery .swiper-slide");

    // Chuyển đổi NodeList thành mảng
    const listMapDay = Array.from(nodeListMap);
    // Lấy danh sách src từ mảng
    const srcList = listMapDay.map((item) => item.getAttribute("data-map"));
    // Chuyển đổi thành định dạng mong muốn
    const listLocation = srcList.map((src) => ({
        item: src
    }));

    // handle expand, collapse

    const collapse = document.querySelectorAll("#tour_Details .title-day > svg:nth-child(2)")
    const expand = document.querySelectorAll("#tour_Details .title-day > svg:nth-child(3)")
    const detail_day = document.querySelectorAll("#tour_Details .detail-day")
    const expandAll = document.querySelector("#tour_Details .expand-all")
    const collapseAll = document.querySelector("#tour_Details .collapseAll")
    const contentDay = document.querySelectorAll("#tour_Details .tour_Details_day > .detail-day > div:nth-child(2)")
    const listTourDetailDay = document.querySelectorAll("#tour_Details .tour_Details_day")
    const listSileDay = document.querySelectorAll("#tour_Details .slide-day")
    const listContentDay = document.querySelectorAll("#tour_Details .detail-day>div:nth-child(2)")
    const collapseAll2 = document.querySelector("#tour_Details .collapseAll2")
    const expandAll2 = document.querySelector("#tour_Details .expand-all2")
    const scrollHeightCommon = detail_day[0].scrollHeight + "px"
    const heightSlide = listSileDay[0].scrollHeight + "px"
    let commonHeight = listTourDetailDay[0].scrollHeight + "px"

    listTourDetailDay.forEach((item, index) => {
        if (index !== 0 && index !== 1 && index !== 2) {
            item.style.height = '0'
            item.style.overflow = 'hidden'
            item.style.padding = '0'
            item.style.borderBottom = '0'
        }
    })


    collapse.forEach((collapse, index) => {
        collapse.addEventListener('click', () => {
            detail_day[index].style.height = 0
            detail_day[index].style.overflow = 'hidden'
            listSileDay[index].style.height = 0
            listSileDay[index].style.overflow = 'hidden'
            listTourDetailDay[index].style.height = 'fit-content';
            listTourDetailDay[index].style.overflow = 'hidden'
            collapse.style.display = 'none'
            expand[index].style.display = 'block'
        })
    })

    expand.forEach((expand, index) => {
        expand.addEventListener('click', () => {
            detail_day[index].style.height = scrollHeightCommon
            detail_day[index].style.overflow = 'visible'
            listSileDay[index].style.height = heightSlide
            listSileDay[index].style.overflow = 'visible'
            listTourDetailDay[index].style.height = commonHeight;
            listTourDetailDay[index].style.overflow = 'visible'
            collapse[index].style.display = 'block'
            expand.style.display = 'none'
        })
    })

    collapseAll2.addEventListener('click', () => {
        expandAll.style.display = 'flex'
        collapseAll2.style.display = 'none'
        conllapseAllFunc()
    })

    expandAll.addEventListener('click', () => {
        collapseAll2.style.display = 'flex'
        expandAll.style.display = 'none'
        expandAll2.style.display = 'none'
        collapseAll.style.display = 'flex'
        expandAllFunc()
    })

    expandAll2.addEventListener('click', () => {
        expandAll2.style.display = 'none'
        collapseAll.style.display = 'flex'
        expandAllFunc()
    })

    collapseAll.addEventListener('click', () => {
        expandAll2.style.display = 'flex'
        collapseAll.style.display = 'none'
        expandAll.style.display = 'flex'
        collapseAll2.style.display = 'none'
        conllapseAllFunc()
    })

    const conllapseAllFunc = () => {
        collapse.forEach((collapse, index) => {
            collapse.style.display = 'none'
            expand[index].style.display = 'block'
            detail_day[index].style.height = 0
            detail_day[index].style.overflow = 'hidden'
            listSileDay[index].style.height = 0
            listSileDay[index].style.overflow = 'hidden'
            listTourDetailDay[index].style.height = 'fit-content'
            listTourDetailDay[index].style.overflow = 'hidden'
            listTourDetailDay[index].style.borderBottom = '1px solid #EAEAEA'
            if (window.innerWidth < 768) {
                listTourDetailDay[index].style.padding = '6.4rem 0'
            } else {
                listTourDetailDay[index].style.padding = '2rem 0'
            }
        })

        document.querySelector("#tour_Details").scrollIntoView({
            // 			behavior: 'smooth'
        })
    }

    const expandAllFunc = () => {
        collapseAll2.style.display = 'flex'
        expandAll.style.display = 'none'
        expand.forEach((expand, index) => {
            detail_day[index].style.height = scrollHeightCommon
            detail_day[index].style.overflow = 'visible'
            listSileDay[index].style.height = heightSlide
            listSileDay[index].style.overflow = 'visible'
            listTourDetailDay[index].style.height = commonHeight;
            listTourDetailDay[index].style.overflow = 'visible'
            expand.style.display = 'none'
            collapse[index].style.display = 'block'
            listTourDetailDay.forEach((item, index) => {
                if (window.innerWidth < 768 && index !== 0 && index !== 1 && index !== 2) {
                    listTourDetailDay[index].style.padding = '6.4rem 0'
                    listTourDetailDay[index].style.borderBottom = '1px solid #EAEAEA'
                } else if (window.innerWidth >= 768 && index !== 0 && index !== 1 && index !== 2) {
                    listTourDetailDay[index].style.padding = '2rem 0'
                    listTourDetailDay[index].style.borderBottom = '1px solid #EAEAEA'
                }
            })
        })
    }

    // =============================handle change tab category=============================

    const listTab = document.querySelectorAll(".category-name > span")
    const arrayCategory = []
    arrayCategory.push(
        document.querySelector("#overview .overview-tour"),
        document.querySelector("#intinery"),
        document.querySelector("#tour_Details"),
        document.querySelector("#about-tour-detail .tour-price"),
        document.querySelector("#about-tour-detail .important-notes"),
        document.querySelector("#about-tour-detail .what-include"),
        document.querySelector("#about-tour-detail .booking-condition")
    )

    listTab.forEach((item, index) => {

        item.addEventListener(("click"), () => {
            arrayCategory[index].scrollIntoView({
                block: "start",
                behavior: "smooth"
            })
            listTab.forEach((tab) => {
                tab.classList.remove("active")
            })
            item.classList.add("active")
        })

    })

    var tourWithDes = new Swiper('.tourWithDestinationSwiper', {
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
                    if (!viewed[index]) {
                        tourItemHover[index].style.visibility = 'visible'
                        tourItemHover[index].style.opacity = '1'
                        viewed[index] = true
                    } else {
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


    const bookTourDetail = () => {

        document.querySelector(".popup-booktour-with-tour").style.visibility = 'visible'
        document.querySelector(".popup-booktour-with-tour").style.opacity = '1'

        let bikeArray = []
        <?php
        $arraySlug = [];
        $dataMotoSlug = array("honda-crf-300l", "honda-xr150l", "honda-crf300l");

        for ($i = 0; $i <= 2; $i++) {
            $postMoto = get_page_by_path($dataMotoSlug[$i], OBJECT, 'motor');
            $postId = $postMoto->ID;

            $price =  get_field('price', $postMoto->ID);
            $string = implode(', ', $price);
        ?>
            bikeArray.push({
                "one": <?php echo $price['one_rider'] ?>,
                "two": <?php echo $price['two_rider'] ?>,
                "three": <?php echo $price['three_rider'] ?>,
                "morethanthree": <?php echo $price['more_than_three_rider'] ?>
            })

        <?php } ?>


        const bookFormWithTourThumbnail = document.querySelector(".book-form-with-tour .tourList-slide-info-img img")
        const bookFormWithTourPrice = document.querySelector(".book-form-with-tour .tour-item-price span")
        const bookFormWithTourTitle = document.querySelector(".book-form-with-tour .tourList-slide-info .tour-item-title a")
        const bookFormWithTourDuration = document.querySelector(
            ".book-form-with-tour .tour-info-detail-item:nth-child(1) p span:last-child")
        const bookFormWithTourDestination = document.querySelector(
            ".book-form-with-tour .tour-info-detail-item:nth-child(2) p span:last-child")
        const bookFormWithTourTourLevel = document.querySelector(
            ".book-form-with-tour .tour-info-detail-item:nth-child(3) p span:last-child")
        const bookFormWithTourHighlight = document.querySelector(".book-form-with-tour .tour-booking-info-detail-item ul")
        const bookFormWithTourDestinationList = document.querySelector(".book-form-with-tour .tour-booking-info-detail-item ol")
        const bookFormWithTourPickup = document.querySelector(
            ".book-form-with-tour .tour-booking-info-detail-item.pickup>p span")
        const bookFormWithTourSuitableBikes = document.querySelector(
            ".book-form-with-tour .tour-booking-info-detail-item.suitable-bikes>p span")

        const contactFormWithTourThumbnail = document.querySelector(".contact-in-detail .tourList-slide-info-img img")
        const contactFormWithTourPrice = document.querySelector(".contact-in-detail .tour-item-price span")
        const contactFormWithTourTitle = document.querySelector(".contact-in-detail .tourList-slide-info .tour-item-title a")
        const contactFormWithTourDuration = document.querySelector(
            ".contact-in-detail .tour-info-detail-item:nth-child(1) p span:last-child")
        const contactFormWithTourDestination = document.querySelector(
            ".contact-in-detail .tour-info-detail-item:nth-child(2) p span:last-child")
        const contactFormWithTourTourLevel = document.querySelector(
            ".contact-in-detail .tour-info-detail-item:nth-child(3) p span:last-child")
        const contactFormWithTourHighlight = document.querySelector(".contact-in-detail .tour-booking-info-detail-item ul")
        const contactFormWithTourDestinationList = document.querySelector(".contact-in-detail .tour-booking-info-detail-item ol")
        const contactFormWithTourPickup = document.querySelector(
            ".contact-in-detail .tour-booking-info-detail-item.pickup>p span")
        const contactFormWithTourSuitableBikes = document.querySelector(
            ".contact-in-detail .tour-booking-info-detail-item.suitable-bikes>p span")

        const provisionalRight = document.querySelectorAll(".provisional .provisional-right")
        const bankServiceCharge = document.querySelectorAll(".bank-service-charge .provisional-right")
        const durationDetail = "<?php if (get_field('duration')) {
                                    echo esc_html(get_field('duration'));
                                } ?>"
        const durationDetailDayArray = durationDetail.split(" ");
        let dayDetail = 0
        if (durationDetailDayArray[0])
            dayDetail = parseInt(durationDetailDayArray[0])
        bookFormWithTourThumbnail.src = "<?php the_post_thumbnail_url() ?>"
        bookFormWithTourPrice.innerText =
            "$<?php echo esc_html(get_field('tour_price') ?: '1000'); ?> / Day"
        bookFormWithTourTitle.innerHTML = "<?php the_title() ?>"
        bookFormWithTourTitle.href = "<?php the_permalink() ?>"
        bookFormWithTourDuration.innerText =
            "<?php if (get_field('duration')) {
                    echo esc_html(get_field('duration'));
                } ?>"
        bookFormWithTourDestination.innerText =
            "<?php if (get_field('short_destination')) {
                    echo esc_html(get_field('short_destination'));
                } ?>"
        bookFormWithTourTourLevel.innerHTML =
            "<?php if (get_field('tour_level')) {
                    echo esc_html(get_field('tour_level'));
                } ?>"
        bookFormWithTourHighlight.innerHTML = ""
        <?php
        $highlights = get_field('highlight');
        if ($highlights) {
            foreach ($highlights as $tour) {
        ?>
                bookFormWithTourHighlight.innerHTML += "<li><p><?php echo ($tour['content']); ?>	</p></li>"
        <?php }
        } ?>

        bookFormWithTourDestinationList.innerHTML = ""
        <?php
        $rows = get_field('destination');
        if ($rows) {
            foreach ($rows as $row) { ?>
                bookFormWithTourDestinationList.innerHTML += "<li><p><?php echo ($row['title']); ?>	</p></li>"
        <?php }
        } ?>

        bookFormWithTourPickup.innerText = "<?php echo esc_html(get_field('pickup_from')); ?>"
        bookFormWithTourSuitableBikes.innerHTML = ""
        <?php
        $featured_posts = get_field('motor');
        if ($featured_posts) {
            foreach ($featured_posts as $featured_post) { ?>
                bookFormWithTourSuitableBikes.innerHTML += "<?php echo $featured_post->post_title; ?>,&nbsp;"
        <?php }
        } ?>

        contactFormWithTourThumbnail.src = "<?php the_post_thumbnail_url() ?>"
        contactFormWithTourPrice.innerText =
            "$<?php echo esc_html(get_field('tour_price') ?: '1000'); ?> / Day"
        contactFormWithTourTitle.innerHTML = "<?php the_title() ?>"
        contactFormWithTourTitle.href = "<?php the_permalink() ?>"
        contactFormWithTourDuration.innerText =
            "<?php if (get_field('duration')) {
                    echo esc_html(get_field('duration'));
                } ?>"
        contactFormWithTourDestination.innerText =
            "<?php if (get_field('short_destination')) {
                    echo esc_html(get_field('short_destination'));
                } ?>"
        contactFormWithTourTourLevel.innerHTML =
            "<?php if (get_field('tour_level')) {
                    echo esc_html(get_field('tour_level'));
                } ?>"
        contactFormWithTourHighlight.innerHTML = ""
        <?php
        $highlights = get_field('highlight');
        if ($highlights) {
            foreach ($highlights as $tour) {
        ?>
                contactFormWithTourHighlight.innerHTML += "<li><p><?php echo ($tour['content']); ?>	</p></li>"
        <?php }
        } ?>

        contactFormWithTourDestinationList.innerHTML = ""
        <?php
        $rows = get_field('destination');
        if ($rows) {
            foreach ($rows as $row) { ?>
                contactFormWithTourDestinationList.innerHTML += "<li><p><?php echo ($row['title']); ?>	</p></li>"
        <?php }
        } ?>

        contactFormWithTourPickup.innerText = "<?php echo esc_html(get_field('pickup_from')); ?>"
        contactFormWithTourSuitableBikes.innerHTML = ""
        <?php
        $featured_posts = get_field('motor');
        if ($featured_posts) {
            foreach ($featured_posts as $featured_post) { ?>
                contactFormWithTourSuitableBikes.innerHTML += "<?php echo $featured_post->post_title; ?>,&nbsp;"
        <?php }
        } ?>

        document.querySelector(".book-form-with-tour .book-form-tour-confirm table tbody>tr:nth-child(7)>td")
            .innerText = "<?php if (get_field('duration')) {
                                echo esc_html(get_field('duration'));
                            } ?>"
        document.querySelector(".book-form-with-tour .book-form-tour-confirm table tbody>tr:nth-child(8)>td")
            .innerText = "<?php if (get_field('tour_level')) {
                                echo esc_html(get_field('tour_level'));
                            } ?>"
        const destinationFromTo = "<?php if (get_field('short_destination')) {
                                        echo esc_html(get_field('short_destination'));
                                    } ?>"
        const desSplit = destinationFromTo.split("-")
        document.querySelector(".book-form-with-tour select[name='start-city']").options[0].text = desSplit[0];
        document.querySelector(".book-form-with-tour select[name='end-city']").options[0].text = desSplit[1];
        document.querySelector(".book-form-with-tour tr:nth-child(4) td span:nth-child(1)").innerText = desSplit[0];
        document.querySelector(".book-form-with-tour tr:nth-child(4) td span:nth-child(2)").innerText = desSplit[1];

        const provisional = document.querySelector(".book-form-with-tour .provisional .provisional-right>p .dollar-price")
        const bankCharge = document.querySelector(
            ".book-form-with-tour .bank-service-charge .provisional-right>p .dollar-price")
        const totalAmount = document.querySelector(".book-form-with-tour .total-amount-result-right .dollar-price")
        const groupRider1 = document.querySelector(".popup-booktour-with-tour .group-riders-input-number:first-child")
        let totalPrice = 0;
        let minPrice = 0;
        if (bikeArray[0].one) {
            minPrice = bikeArray[0].one
        }
        for (let i = 0; i < bikeArray.length; i++) {
            if (minPrice > bikeArray[i].one) {
                minPrice = bikeArray[i].one
            }
        }
        const rider1 = document.querySelector(".popup-booktour-with-tour .group-riders-input-number:first-child")
        const rider2 = document.querySelector(".popup-booktour-with-tour .group-riders-input-number:nth-child(2)")
        const rider3 = document.querySelector(".popup-booktour-with-tour .group-riders-input-number:nth-child(3)")
        const rider4 = document.querySelector(".popup-booktour-with-tour .group-riders-input-number:nth-child(6)")
        rider1.dataset.priceonerider = bikeArray[0].one
        rider1.dataset.pricetworiders = bikeArray[0].two
        rider1.dataset.pricethreeriders = bikeArray[0].three
        rider1.dataset.pricemorethanthreeriders = bikeArray[0].morethanthree
        rider2.dataset.priceonerider = bikeArray[1].one
        rider2.dataset.pricetworiders = bikeArray[1].two
        rider2.dataset.pricethreeriders = bikeArray[1].three
        rider2.dataset.pricemorethanthreeriders = bikeArray[1].morethanthree
        rider3.dataset.priceonerider = bikeArray[2].one
        rider3.dataset.pricetworiders = bikeArray[2].two
        rider3.dataset.pricethreeriders = bikeArray[2].three
        rider3.dataset.pricemorethanthreeriders = bikeArray[2].morethanthree
        const ridersAll = document.querySelectorAll(".popup-booktour-with-tour .group-riders-input-number")
        for (let i = 0; i <= 2; i++) {
            if (minPrice == ridersAll[i].dataset.priceonerider) {
                ridersAll[i].querySelector('input').value = "1";
                totalPrice = parseInt(ridersAll[i].dataset.priceonerider)
                const proVnd = totalPrice * dayDetail
                const bankVnd = (totalPrice * 0.035 * dayDetail).toFixed(2)
                const totalVnd = ((totalPrice + totalPrice * 0.035) * dayDetail).toFixed(2)
                provisional.innerText = String(totalPrice * dayDetail)
                bankCharge.innerText = String((totalPrice * 0.035 * dayDetail).toFixed(2))
                totalAmount.innerText = String(((totalPrice + totalPrice * 0.035) * dayDetail).toFixed(2))
                document.querySelector(`.book-form-tour-confirm tr:nth-child(9) span:nth-child(${2*i+1})`).innerText = '(x1)'
                document.querySelector('.popup-booktour-with-tour input[name="group-riders4"]').max = 1
                document.querySelector("input[name='usd-hidden']").value = ((totalPrice + totalPrice * 0.035) * dayDetail).toFixed(2)
                document.querySelector("input[name='usd-deposit-hidden']").value = '200'
                convertCurrency(proVnd, bankVnd, totalVnd)

                break;
            }
        }

        function convertCurrency(p, b, t) {
            const usdProviAmount = p;
            const usdBankAmount = b;
            const usdTotalAmount = t;
            const apiKey = "9e03d394811f9fdec0f34fe8";
            const apiUrl = `https://open.er-api.com/v6/latest/USD?app_id=${apiKey}`;

            fetch(apiUrl)
                .then(response => response.json())
                .then(data => {
                    const vndRate = data.rates.VND;
                    const convertedProviAmount = (usdProviAmount * vndRate).toFixed(0);
                    const convertedBankAmount = (usdBankAmount * vndRate).toFixed(0);
                    const convertedTotalAmount = (usdTotalAmount * vndRate).toFixed(0);
                    document.querySelector(".provisional .vietnammese-price").innerText = `${convertedProviAmount}`;
                    document.querySelector(".bank-service-charge .vietnammese-price").innerText = `${convertedBankAmount}`;
                    document.querySelector(".total-amount-result .vietnammese-price").innerText = `${convertedTotalAmount}`;
                    document.querySelector("input[name='vnd-hidden']").value = (usdTotalAmount * vndRate).toFixed(0)
                    document.querySelector("input[name='vnd-deposit-hidden']").value = (200 * vndRate).toFixed(0)
                })
                .catch(error => {
                    console.error("Error fetching data:", error);
                });
        }
        const priceChange = () => {

            const inputRider1 = document.querySelector(".popup-booktour-with-tour .group-riders-button-minus1 ~ span input")
            const inputRider2 = document.querySelector(".popup-booktour-with-tour .group-riders-button-minus2 ~ span input")
            const inputRider3 = document.querySelector(".popup-booktour-with-tour .group-riders-button-minus3 ~ span input")
            const inputRider4 = document.querySelector(".popup-booktour-with-tour .group-riders-button-minus4 ~ span input")
            const totalPax = document.querySelector(
                ".popup-booktour-with-tour .total-pax .total-pax-number p>span:first-child").innerText
            const numberRider = parseInt(inputRider1.value) + parseInt(inputRider2.value) + parseInt(inputRider3.value)
            const pavillionCheck = []
            let minNew = 0
            totalPrice = 0
            for (let i = 0; i <= 2; i++) {
                if (ridersAll[i].querySelector("input").value != 0) {
                    for (let j = 0; j < ridersAll[i].querySelector("input").value; j++) {
                        pavillionCheck.push(parseInt(ridersAll[i].dataset.priceonerider / 2))
                    }
                }
            }
            pavillionCheck.sort(function(a, b) {
                return a - b
            });

            for (let i = 0; i <= 2; i++) {
                if (ridersAll[i].querySelector("input").value == 0) {
                    totalPrice = totalPrice
                } else if (ridersAll[i].querySelector("input").value == 1) {
                    totalPrice = totalPrice + parseInt(ridersAll[i].dataset.priceonerider)
                } else if (ridersAll[i].querySelector("input").value == 2) {
                    totalPrice = totalPrice + parseInt(ridersAll[i].dataset.pricetworiders)
                } else if (ridersAll[i].querySelector("input").value == 3) {
                    totalPrice = totalPrice + parseInt(ridersAll[i].dataset.pricethreeriders)
                } else {
                    totalPrice = totalPrice + parseInt(ridersAll[i].dataset.pricemorethanthreeriders)
                }
            }
            for (let i = 0; i < ridersAll[3].querySelector("input").value; i++) {
                totalPrice = totalPrice + pavillionCheck[i]
            }

            if (document.querySelector(".popup-booktour-with-tour table tr:nth-child(10) td").innerText == "Yes") {
                const proVnd = (totalPrice + 150) * dayDetail
                const bankVnd = ((totalPrice + 150) * 0.035 * dayDetail).toFixed(2)
                const totalVnd = ((totalPrice + 150 + (totalPrice + 150) * 0.035) * dayDetail).toFixed(2)
                provisional.innerText = String((totalPrice + 150) * dayDetail)
                bankCharge.innerText = String(((totalPrice + 150) * 0.035 * dayDetail).toFixed(2))
                totalAmount.innerText = String(((totalPrice + 150 + (totalPrice + 150) * 0.035) * dayDetail).toFixed(2))
                document.querySelector("input[name='usd-hidden']").value = ((totalPrice + 150 + (totalPrice + 150) * 0.035) * dayDetail).toFixed(2)
                convertCurrency(proVnd, bankVnd, totalVnd)
            } else {
                const proVnd = totalPrice * dayDetail
                const bankVnd = (totalPrice * 0.035 * dayDetail).toFixed(2)
                const totalVnd = ((totalPrice + totalPrice * 0.035) * dayDetail).toFixed(2)
                provisional.innerText = String(totalPrice * dayDetail)
                bankCharge.innerText = String((totalPrice * 0.035 * dayDetail).toFixed(2))
                totalAmount.innerText = String(((totalPrice + totalPrice * 0.035) * dayDetail).toFixed(2))
                document.querySelector("input[name='usd-hidden']").value = ((totalPrice + totalPrice * 0.035) * dayDetail).toFixed(2)
                convertCurrency(proVnd, bankVnd, totalVnd)
            }
            document.querySelector('.popup-booktour-with-tour input[name="group-riders4"]').max = numberRider
        }
        document.querySelector(".popup-booktour-with-tour .group-riders-button-plus1").addEventListener('click', (e) => {
            e.preventDefault();
            priceChange()
        })
        document.querySelector(".popup-booktour-with-tour .group-riders-button-plus2").addEventListener('click', (e) => {
            e.preventDefault();
            priceChange()
        })
        document.querySelector(".popup-booktour-with-tour .group-riders-button-plus3").addEventListener('click', (e) => {
            e.preventDefault();
            priceChange()
        })
        document.querySelector(".popup-booktour-with-tour .group-riders-button-plus4").addEventListener('click', (e) => {
            e.preventDefault();
            priceChange()
        })
        document.querySelector(".popup-booktour-with-tour .group-riders-button-minus1").addEventListener('click', (e) => {
            e.preventDefault();
            priceChange()
        })
        document.querySelector(".popup-booktour-with-tour .group-riders-button-minus2").addEventListener('click', (e) => {
            e.preventDefault();
            priceChange()
        })
        document.querySelector(".popup-booktour-with-tour .group-riders-button-minus3").addEventListener('click', (e) => {
            e.preventDefault();
            priceChange()
        })
        document.querySelector(".popup-booktour-with-tour .group-riders-button-minus4").addEventListener('click', (e) => {
            e.preventDefault();
            priceChange()
        })

        const fromDate = document.querySelector(".popup-booktour-with-tour input[name='departure-date']");
        const toDate = document.querySelector(".popup-booktour-with-tour input[name='end-date']");
        const currentDateNew = new Date();
        fromDate.value = currentDateNew.toISOString().split('T')[0];
        fromDate.min = currentDateNew.toISOString().split('T')[0];

        const fiveDaysLater = new Date(currentDateNew);
        fiveDaysLater.setDate(currentDateNew.getDate() + dayDetail);
        toDate.value = fiveDaysLater.toISOString().split('T')[0];
        toDate.min = fiveDaysLater.toISOString().split('T')[0];
        document.querySelector(".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(5) td").innerText = `${fromDate.value}`
        document.querySelector(".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(6) td").innerText = `${toDate.value}`


        fromDate.addEventListener('change', function() {
            const fiveDaysLater = new Date(this.value);
            fiveDaysLater.setDate(fiveDaysLater.getDate() + dayDetail);
            toDate.value = fiveDaysLater.toISOString().split('T')[0];
            document.querySelector(".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(6) td").innerText = `${toDate.value}`
        });

        toDate.addEventListener('change', function() {
            const fiveDaysBefore = new Date(this.value);
            fiveDaysBefore.setDate(fiveDaysBefore.getDate() - dayDetail);
            fromDate.value = fiveDaysBefore.toISOString().split('T')[0];
            document.querySelector(".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(5) td").innerText = `${fromDate.value}`
        });

        document.querySelectorAll(".popup-booktour-with-tour .book-tour-form-type input[name='confirm-radio']").forEach(
            item => {
                item.addEventListener('change', () => {
                    priceChange()
                })
            })

        document.addEventListener("DOMContentLoaded", function() {
            let iconViewBike = document.querySelectorAll(".item-top-name button")
            let item_table = document.querySelectorAll(".tour-prices-bikes-table-item")
            iconViewBike.forEach((item, index) => {
                item.addEventListener("click", () => {
                    let bikeName = item_table[index].getAttribute("data-name")
                })
            })
        })

        document.querySelector(".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(2) td span:first-child").innerText = '1'
        document.querySelector(".popup-booktour-with-tour .book-form-tour-confirm table tbody tr:nth-child(10) td").innerText = "No"
    }

    document.querySelectorAll(".book-with-tour-detail").forEach((item, index) => {
        item.addEventListener('click', () => {
            bookTourDetail()
        })
    })

    document.querySelector(".btn-join-mb").addEventListener('click', () => {
        bookTourDetail()
    })
</script>

<?php get_footer() ?>