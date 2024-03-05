<?php

/**
 * Template Name: Souvernir
 * Template Post Type: page
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */
wp_enqueue_style('global', get_theme_file_uri() . '/assets/css/global.css');
get_header();
?>
<style>
    #souvernir {
        width: 100%;
        margin-bottom: 6.25rem;
    }

    .thumb-right .default>div:nth-child(2)>span {
        margin-right: 0.25rem;
    }

    .popup_size .info-bot>div>span {
        color: #6A6A6A !important;
    }

    #souvernir .banner {
        height: 23rem;
        position: relative;
    }

    #souvernir .banner-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        height: 100%;
    }

    section.detail-cate-item .btn-next-detail-item,
    section.detail-cate-item .btn-prev-detail-item {
        transition: all 300ms;
    }

    #souvernir .banner>img.banner {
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

    #souvernir .banner>.overlay-banner {
        background: linear-gradient(180deg, rgba(2, 2, 2, 0.18) 28.31%, rgba(2, 2, 2, 0.80) 100%);
        position: absolute;
        inset: 0;
        width: 100%;
        z-index: 1;
    }

    #souvernir .banner .banner-content>h1 {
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

    #souvernir .banner .banner-content>p {
        width: 28.4375rem;
        position: relative;
        z-index: 3;
        color: #FFF;
        text-align: center;
        font-size: 1rem;
        line-height: 120%;
        letter-spacing: 0.0125rem;
    }

    #souvernir .categories .title {
        display: flex;
        padding: 0.81rem 6.25rem;
        margin-bottom: 2.5rem;
        border-bottom: 1px solid #F1F1F1;
        backdrop-filter: blur(6.5px);
    }

    #souvernir .categories .title>span {
        color: #828282;
        font-size: 0.75rem;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: 0.00375rem;
    }

    #souvernir .categories .title>span:last-child {
        color: #262626;
    }

    #souvernir .table-cate {
        display: flex;
        padding: 0 6.25rem;
        justify-content: start;
        align-items: center;
        height: 11.0625rem;
        position: relative;
        height: calc(11.0625rem + 2.5rem);
        padding-bottom: 2.5rem;
    }

    #souvernir .table-cate:before {
        content: '';
        position: absolute;
        width: 100%;
        height: 1px;
        left: 0;
        bottom: 0;
        background-image: linear-gradient(to right, rgba(197, 197, 197, 1) 50%, rgba(197, 197, 197, 0) 0%);
        background-position: bottom;
        background-size: 15px 1px;
        background-repeat: repeat-x;
    }

    section.detail-cate-item .btn-next-detail-item:hover,
    section.detail-cate-item .btn-prev-detail-item:hover {
        background: #F96515;
        border: 0px;
    }

    section.detail-cate-item .btn-next-detail-item:hover path,
    section.detail-cate-item .btn-prev-detail-item:hover path {
        stroke: #fff;
    }

    #souvernir .table-cate>span {
        writing-mode: vertical-rl;
        text-orientation: mixed;
        color: #FFF;
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 120%;
        padding: 0.78rem;
        border: 1px solid #FFF;
        background: #F96515;
        rotate: -180deg;
        height: 102%;
    }

    #souvernir .table-cate .category-item {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        border: 1px solid #C5C5C5
    }

    #souvernir .table-cate .category-item:nth-child(2) {
        border-left: none;
        border-right: none;
    }

    #souvernir .table-cate .category-item:last-child {
        border-left: none;
    }

    #souvernir .table-cate .category-item>span {
        color: #262626;
        background: #fff;
        font-size: 0.875rem;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: 0.00875rem;
        padding: 0.5rem 0.25rem;
        border-top: 1px solid#C5C5C5;
        text-align: center;
        width: 100%;
        height: 2.0625rem;
        cursor: pointer;
    }

    #souvernir .table-cate .category-item.active>span {
        color: #F1F1F1;
        background: #262626;
    }

    #souvernir .table-cate .category-item>img {
        width: 9.96875rem;
        height: 9rem;
    }

    #souvernir .souverni_slide {
        margin: 2.5rem 0;
        padding: 0 6.25rem;
        position: relative;
    }

    #souvernir .category_item_slide .swiper-slide {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        border: 1px solid var(--greyscaletext-20, #A9A9A9);
    }

    #souvernir .category_item_slide .swiper-slide>img {
        height: 20.75rem;
        object-fit: contain;
        width: 100%;
    }

    .img-souvernir-hover {
        position: absolute;
        top: 0;
        left: 0;
        visibility: hidden;
        opacity: 0;
        z-index: 3;
        transition: all 300ms;
    }

    #souvernir .category_item_slide .swiper-slide:hover .img-souvernir-hover {
        visibility: visible;
        opacity: 1;
    }

    .category_item_slide .swiper-slide>div:nth-child(2) {
        display: flex;
        width: 100%;
        flex-direction: column;
        padding: 1rem;
        border-top: 1px solid var(--greyscaletext-20, #A9A9A9);
        border-bottom: 1px solid var(--greyscaletext-20, #A9A9A9);
        gap: 0.5rem;
    }

    .category_item_slide .swiper-slide>div:nth-child(2)>span:first-child {
        color: var(--greyscaletext-80, #262626);
        font-size: 1rem;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: 0.0125rem;
    }

    .category_item_slide .swiper-slide>div:nth-child(2)>span:last-child {
        color: var(--Orange-orange-600, #E35C13);
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 120%;
    }

    .category_item_slide .swiper-slide .size {
        display: flex;
        flex-wrap: wrap;
        margin-bottom: 0.5rem;
        gap: 0.5rem;
    }

    .swiper-slide .size>span {
        color: var(--greyscaletext-50, #454545);
        font-size: 0.875rem;
        line-height: 120%;
        letter-spacing: 0.00875rem;
        padding: 0.25rem 0.5rem;
        border: 1px solid var(--greyscaletext-10, #C5C5C5);
    }

    .category_item_slide .swiper-slide>div:last-child {
        display: flex;
        flex-direction: column;
        padding: 0.75rem 1rem;
    }

    .category_item_slide .swiper-slide {
        /* oad-right: 1.5rem; */
    }

    .swiper-slide .color {
        display: flex;
    }

    .swiper-slide .color>div:not(:last-child) {
        margin-right: 0.5rem;
    }

    .swiper-slide .color>div {
        display: flex;
        align-items: center;
        border: 1px solid #A9A9A9;

    }

    .swiper-slide .color>div {
        display: flex;
        align-items: center;
    }

    .swiper-slide .color>div>div {
        width: 1.5rem;
        height: 1.5rem;
    }

    .swiper-slide .color>div>div {
        border-right: 1px solid var(--greyscaletext-20, #A9A9A9);
        background: var(--greyscaletext-0, #FFF);
    }

    .swiper-slide .color>div>span,
    .swiper-slide .color>div>span {
        color: #454545;
        font-size: 0.875rem;
        line-height: 120%;
        letter-spacing: 0.00875rem;
        padding: 0 0.25rem;
    }

    .btn-next-item,
    .btn-prev-item {
        top: 50%;
        position: absolute;
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 50%;
        border: 0.75px solid #262626;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10;
    }

    .btn-next-item>svg,
    .btn-prev-item>svg {
        width: 1rem;
        height: 1rem;
    }

    .btn-next-item {
        right: 2rem;
    }

    .btn-prev-item {
        left: 2rem;
    }

    section.detail-cate-item {
        display: flex;
        padding: 0 6.25rem;
        height: 35.5625rem;
    }

    section.detail-cate-item .detail-content-left {
        width: 47.3rem;
        margin-right: 4.62rem;
        border: 1px solid var(--greyscaletext-10, #C5C5C5);
        display: flex;
    }

    section.detail-cate-item .thumb-right {
        width: 11.87269rem;

    }

    section.detail-cate-item .thumb-right .default {
        width: 100%;
        position: relative;
        height: 11.875rem;
    }

    section.detail-cate-item .thumb-right .default .overlay {
        position: absolute;
        z-index: 1;
        background: rgba(0, 0, 0, 0.40);
        width: 100%;
        height: 100%;
        top: 0;
        bottom: 0;
    }

    section.detail-cate-item .thumb-right .default>div:nth-child(2) {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 2;
        display: flex;
        align-items: center;
    }

    .thumb-right .default>div:nth-child(2)>span {
        color: var(--greyscaletext-0, #FFF);
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 120%;
    }

    .thumb-right .default>div:nth-child(2)>svg {
        width: 1.5rem;
        height: 1.5rem;
    }

    .thumb-right .default>img {
        width: 100%;
        object-fit: contain;
        height: 100%;
    }

    section.detail-cate-item .detail-content-left .detail_item_slide {
        flex: 1;
        border-right: 1px solid #C5C5C5;

    }

    .detail_item_slide .swiper-slide>img,
    .slide-thumbs .swiper-slide>img {
        width: 100%;
        object-fit: contain;
        height: 100%;
    }

    .detail_item_slide .swiper-slide {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 0 1.94rem;
    }


    section.detail-cate-item .btn-next-detail-item,
    section.detail-cate-item .btn-prev-detail-item {
        width: 2.25rem;
        height: 2.25rem;
        position: absolute;
        top: 50%;
        border-radius: 50%;
        border: 0.75px solid var(--greyscaletext-80, #262626);
        z-index: 10;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
    }

    section.detail-cate-item .btn-next-detail-item {
        right: 1rem;
    }

    section.detail-cate-item .btn-prev-detail-item {
        left: 1rem;
    }

    .btn-next-detail-item>svg,
    .btn-prev-detail-item>svg {
        width: 1rem;
        height: 1rem;
    }

    .thumb-right .slide-thumbs {
        height: calc(100% - 11.875rem);
    }

    .thumb-right .slide-thumbs .swiper-slide {
        border-bottom: 1px solid #C5C5C5;
    }

    .thumb-right .slide-thumbs .swiper-slide-thumb-active {
        border: 1px solid #262626;
    }

    section.detail-cate-item .detail-content-right {
        display: flex;
        flex-direction: column;
        width: calc(100% - 4.62rem - 47.3rem);
    }

    .detail-content-right h3 {
        color: var(--greyscaletext-80, #262626);
        font-size: 2rem;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: 0.005rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #C5C5C5;
    }

    .detail-content-right>span {
        color: var(--Orange-orange-600, #E35C13);
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 120%;
        margin-top: 1rem;
        padding-bottom: 0.88rem;
    }

    .detail-content-right>p {
        color: var(--Grey-grey-500, #3D3D3D);
        font-size: 0.875rem;
        line-height: 150%;
        letter-spacing: 0.00219rem;
        align-self: stretch;
        border-bottom: 1px solid #C5C5C5;
        padding-bottom: 1rem;

    }

    .detail-content-right>.infomation {
        margin-top: 1rem;
        margin-bottom: 2rem;
    }

    .detail-content-right>.infomation>div span {
        color: var(--greyscaletext-50, #454545);
        font-size: 0.875rem;
        line-height: 120%;
        letter-spacing: 0.00875rem;
    }

    .detail-content-right>.infomation>div span>strong {
        margin-right: 0.5rem;
    }

    .detail-content-right>.infomation>div {
        margin-bottom: 0.75rem;
    }

    .detail-content-right>.infomation .color {
        display: flex;
        align-items: center;
    }

    .detail-content-right>.infomation .color>div {
        display: flex;
        justify-content: center;
        align-items: center;
        border: 1px solid var(--greyscaletext-80, #262626);
        height: 1.5rem;
    }

    .infomation .color>div>div {
        width: 1.5rem;
        height: 1.5rem;
        background: var(--greyscaletext-80, #262626);
    }

    .infomation .color>div>span {
        padding: 0.25rem 0.5rem;
    }

    .infomation .size {
        display: flex;
    }

    .infomation .size>span:not(:first-child),
    .infomation .size>span:not(:last-child) {
        display: flex;
        padding: 0.25rem 0.5rem;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        border: 1px solid var(--greyscaletext-10, #C5C5C5);
        margin-right: 0.5rem;
    }

    .infomation .size>span:first-child,
    .infomation .size>span:last-child {
        padding: 0;
        border: none;
    }

    .infomation .size>span:last-child {
        color: #F96515;
        font-weight: 700;
        border-bottom: 2px solid #F96515;
        cursor: pointer;
        position: relative;
    }

    .infomation>.box-btn button {
        width: 8.6875rem;
        height: 2.75rem;

        font-size: 0.875rem;
        font-weight: 700;
        line-height: 120%;
        background-color: #222;
        margin-top: 2rem;
        cursor: pointer;
    }

    .infomation>.box-btn button>a {
        width: 100%;
        height: 100%;
        color: var(--greyscaletext-0, #FFF);
        text-decoration: none;
        padding: 0.625rem 1.25rem;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .detail-content-right .popup_size {
        display: flex;
        flex-direction: column;
        border: 1px solid #262626;
        width: 18.875rem;
        position: absolute;
        bottom: 65%;
        right: 100%;
        z-index: 10;
        background-color: #fff;
        transition: all 0.3s;
        opacity: 0;
        visibility: hidden;
    }

    .popup_size_mb {
        display: none;
    }

    .detail-content-right .popup_size .title-top {
        padding: 0.5rem 1rem;
        border-bottom: 1px solid #262626;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .detail-content-right .popup_size .title-top>span {
        color: var(--greyscaletext-80, #262626);
        text-align: center;
        font-size: 0.875rem;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: 0.00875rem;
    }

    .detail-content-right .popup_size .info-bot {
        display: flex;
        flex-direction: column;
    }

    .detail-content-right .popup_size .info-bot>div {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .popup_size .info-bot>div>span {
        padding: 0.5rem 1rem;
    }

    .popup_size .info-bot>div>span:first-child {
        width: 4rem;
        text-align: center;
    }

    .popup_size .info-bot>div>span:nth-child(2) {
        width: 7.75rem;
        text-align: center;
    }

    .popup_size .info-bot>div>span:last-child {
        width: 7.25rem;
        text-align: center;
    }

    #souvernir .table-cate .category-item>span {
        position: relative;
        z-index: 2;
    }

    .detail-content-right .popup_size_box {
        position: fixed;
        width: 100vw;
        height: 100vh;
        z-index: 9;
        background: rgba(0, 0, 0, 0.40);
        top: 0;
        left: 0;
        transition: all 0.3s;
        opacity: 0;
        visibility: hidden;
    }

    .size-chart-mb {
        display: none;
    }

    .souverni_slide {
        display: none
    }

    .souverni_slide.active {
        display: block;
    }

    section.detail-cate-item {
        display: none;
    }

    section.detail-cate-item.active {
        display: flex;
    }

    #souvernir .table-cate .category-item>span {
        transition: all 300ms;
    }

    #souvernir .table-cate .category-item img {
        transition: all 300ms;
        object-fit: contain;
    }

    #souvernir .table-cate .category-item {
        overflow: hidden;
    }

    #souvernir .table-cate .category-item:hover img {
        transform: scale(1.1);
    }

    #souvernir .table-cate .category-item.active>span,
    #souvernir .table-cate .category-item:hover>span {
        background: #262626;
        color: #fff;
    }

    .detail-cate-item~p {
        display: none;
    }

    .detail-content-right>.infomation .color>div:not(:last-child) {
        margin-right: 0.5rem;
    }

    .detail-content-right>.infomation .color>div>div {
        border-top: 1px solid #262626;
        border-bottom: 1px solid #262626;
        border-right: 1px solid #262626;
    }

    .material-title-mb {
        display: none;
    }

    .category_item_slide .swiper-slide>div:nth-child(3) {
        display: flex;
        width: 100%;
        flex-direction: column;
        padding: 1rem;
        border-top: 1px solid var(--greyscaletext-20, #A9A9A9);
        border-bottom: 1px solid var(--greyscaletext-20, #A9A9A9);
        gap: 0.5rem;
    }

    .category_item_slide .swiper-slide>div:nth-child(3)>span:first-child {
        color: var(--greyscaletext-80, #262626);
        font-size: 1rem;
        font-weight: 700;
        line-height: 120%;
        letter-spacing: 0.0125rem;
    }

    .category_item_slide .swiper-slide>div:nth-child(3)>span:last-child {
        color: var(--Orange-orange-600, #E35C13);
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 120%;
    }

    @media screen and (max-width: 767px) {
        .img-souvernir-hover {
            display: none;
        }

        section.detail-cate-item .detail-content-left {
            padding: 0 4.27rem;
        }

        .category_item_slide .swiper-wrapper>p {
            font-size: 3.2rem;
        }

        .material-title-mb {
            display: block;
            color: #262626;
            font-size: 4.26667rem;
            font-style: normal;
            font-weight: 700;
            line-height: 120%;
            /* 5.12rem */
            letter-spacing: 0.05333rem;
        }

        section.detail-cate-item .detail-content-left .detail_item_slide {
            border: 1px solid #A9A9A9 !important;
        }

        .swiper-slide .color>div:not(:last-child) {
            margin-right: 2.13rem;
        }

        #souvernir {
            width: 100%;
            margin-bottom: 16rem;
        }

        #souvernir .banner {
            height: 86.66667rem;
        }

        #souvernir .banner-content {
            justify-content: flex-end;
            padding: 4.27rem;
        }

        #souvernir .banner .banner-content>h1 {
            font-size: 8.4584rem;
            letter-spacing: 0.08453rem;
            margin-bottom: 3.2rem;
        }

        #souvernir .banner .banner-content>p {
            font-size: 3.73333rem;
            line-height: 150%;
            letter-spacing: 0.00933rem;
            width: 100%;
            color: #F1F1F1;
        }

        #souvernir .categories .title {
            padding: 4.27rem;
            margin-bottom: 4.27rem;
        }

        #souvernir .categories .title>span {
            font-size: 3.2rem;
            letter-spacing: 0.016rem
        }

        #souvernir .table-cate {
            padding: 0 4.27rem;
            height: 32rem;
        }

        #souvernir .table-cate .category-item>img {
            width: 24.66667rem;
            height: 24rem;
            ;
        }

        #souvernir .table-cate .category-item>span {
            height: 8rem;
            font-size: 3.2rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #souvernir .table-cate>span {
            width: 19.2rem;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 4.26667rem;
            height: 102%;
        }

        #souvernir .souverni_slide {
            margin-top: 5.33rem;
            margin-bottom: 8.53rem;
            padding: 0;
        }

        .btn-next-item,
        .btn-prev-item {
            display: none;
        }

        .category_item_slide .swiper-wrapper {
            margin-left: 4.27rem;
        }

        #souvernir .category_item_slide .swiper-slide>img {
            height: 43.73333rem;
        }

        .category_item_slide .swiper-slide>div:nth-child(2)>span:first-child {
            font-size: 3.73333rem;
            letter-spacing: 0.03733rem;
        }

        .category_item_slide .swiper-slide>div:nth-child(2)>span:last-child {
            font-size: 3.73333rem;
            letter-spacing: 0.03733rem;
        }

        .category_item_slide .swiper-slide>div:nth-child(2) {
            padding: 3.2rem;
        }

        .category_item_slide .swiper-slide>div:last-child {
            width: 100%;
            padding: 3.2rem;
        }

        .category_item_slide .swiper-slide .size {
            gap: 1.07rem;
            margin-bottom: 3.2rem;
        }

        .swiper-slide .size>span {
            font-size: 3.2rem;
            letter-spacing: 0.016rem;
            padding: 1.07rem 2.13rem;
        }

        .swiper-slide .color .black>div,
        .swiper-slide .color>div>div {
            width: 5.33333rem;
            height: 5.33333rem;
        }

        .swiper-slide .color .black>span,
        .swiper-slide .color>div>span {
            font-size: 3.2rem;
            letter-spacing: 0.016rem;
            padding: 0 2.13rem;
        }

        .swiper-slide .color .black {
            margin-right: 2.13rem;
        }

        section.detail-cate-item {
            flex-direction: column;
            height: auto;
            padding: 0;
        }

        section.detail-cate-item .detail-content-left {
            width: 100%;
            height: 115rem;
            flex-direction: column;
            margin-right: 0;
        }

        section.detail-cate-item .detail-content-left .detail_item_slide {
            width: 100%;
            height: 91.46667rem;
            border: none;
        }

        section.detail-cate-item .detail-content-left {
            border-top: none;
            border-left: none;
            border-right: none;
        }

        section.detail-cate-item .thumb-right {
            height: 22.9rem;
            width: 100%;
            display: flex;
        }

        section.detail-cate-item .thumb-right .default {
            height: 22.9rem;
            width: 22.9rem;
        }

        .thumb-right .slide-thumbs {
            height: 100%;
            flex: 1;
        }

        .thumb-right .slide-thumbs .swiper-slide {
            border-top: 1px solid #c5c5c5;
            border-left: 1px solid #c5c5c5;
            border-bottom: 0;
        }

        .thumb-right .slide-thumbs .swiper-slide-active {
            border: 1px solid #262626 !important;
        }

        section.detail-cate-item .btn-next-detail-item,
        section.detail-cate-item .btn-prev-detail-item {
            width: 8.53307rem;
            height: 8.53307rem;
        }

        .btn-next-detail-item>svg,
        .btn-prev-detail-item>svg {
            width: 4.2664rem;
            height: 4.2664rem;
        }

        section.detail-cate-item .btn-next-detail-item {
            right: 3.2rem;
        }

        section.detail-cate-item .btn-prev-detail-item {
            left: 3.2rem;
        }

        .detail_item_slide .swiper-slide>img {
            width: 81rem;
        }

        section.detail-cate-item .detail-content-right {
            margin-top: 6.4rem;
            width: 100%;
            padding: 0 4.27rem;
        }

        .detail-content-right h3 {
            font-size: 5.33333rem;
            width: 100%;
            padding-bottom: 3.2rem;
        }

        .detail-content-right>span {
            margin-top: 3.2rem;
            font-size: 5.33333rem;
            padding-bottom: 3.2rem;
            border-bottom: 1px solid #c5c5c5;
        }

        .detail-content-right>p {
            font-size: 3.73333rem;
            line-height: 150%;
            letter-spacing: 0.00933rem;
            color: #3D3D3D;
            border-bottom: none;
            order: 1;
        }

        .detail-content-right>.infomation>div {
            margin-bottom: 3.2rem;
        }

        .detail-content-right>.infomation>div span {
            font-size: 3.73333rem;
            letter-spacing: 0.03733rem;
            padding: 2.13rem 4.27rem 2.13rem 0;
        }

        .detail-content-right>.infomation .color>div {
            height: 6.4rem;
        }

        .infomation .color>div>div {
            width: 6.4rem;
            height: 6.4rem;
        }

        .infomation .size>span:not(:first-child),
        .infomation .size>span:not(:last-child) {
            padding: 1.07rem 2.13rem;
            margin-right: 2.13rem;
            height: fit-content;
        }

        .infomation .size>span:last-child {
            display: none;
        }

        .infomation>.box-btn button {
            height: 11.73333rem;
            width: 44.13333rem;
            border: 1px solid #F96515;
            background: #F96515;
            margin-right: 3.2rem;

        }

        .infomation>.box-btn button {
            margin-top: 0;
        }

        .infomation>.box-btn button>a {
            padding: 2.66667rem 5.33333rem;
            font-size: 3.73333rem;
        }

        .size-chart-mb {
            display: flex;
            justify-content: center;
            align-items: center;
            background: transparent;
            height: 11.73333rem;
            width: 44.13333rem;
            border: 1px solid #F96515;
        }

        .size-chart-mb>span {
            color: #F96515 !important;
            font-size: 3.73333rem;
            font-weight: 800;
            line-height: 120%;
            /* 4.48rem */
        }

        .infomation>.box-btn {
            display: flex;
        }

        .popup_size_mb {
            display: flex;
            flex-direction: column;
        }

        .detail-content-right .popup_size_mb .title-top {
            padding: 0.5rem 1rem;
            border-bottom: 1px solid #262626;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
        }

        .detail-content-right .popup_size_mb .title-top>span {
            color: #262626;
            text-align: center;
            font-size: 3.73333rem;
            font-weight: 700;
            line-height: 120%;
            letter-spacing: 0.00875rem;
            padding-left: 4.27rem;
        }

        .detail-content-right .popup_size_mb {
            margin-bottom: 0 !important;
        }

        .detail-content-right .popup_size_mb .info-bot {
            display: flex;
            flex-direction: column;
            background: #fff;
        }

        .detail-content-right .popup_size_mb .info-bot>div {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .popup_size_mb .info-bot>div>span {
            padding: 2.13rem 4.27rem;
        }

        .popup_size_mb .info-bot>div>span:first-child {
            width: 4rem;
            text-align: center;
        }

        .popup_size_mb .info-bot>div>span:nth-child(2) {
            width: 7.75rem;
            text-align: center;
        }

        .popup_size_mb .info-bot>div>span:last-child {
            width: 7.25rem;
            text-align: center;
        }

        /* .detail-content-right .popup_size_mb{
        position: fixed;
        width: 100vw;
        height: 100vh;
        z-index: 9;
        background: rgba(0, 0, 0, 0.40);
        top: 0;
        left: 0;
        transition: all 0.3s;
        opacity: 0;
        visibility: hidden;
    } */
        .popup_size_mb .info-bot>div>span:first-child {
            width: 17.06667rem;
        }

        .popup_size_mb .info-bot>div>span:nth-child(2) {
            width: 33.06667rem;
        }

        .popup_size_mb .info-bot>div>span:last-child {
            width: 30.93333rem;
        }

        .infomation .size>span:first-child {
            padding-left: 0;
        }

        .detail-content-right>.infomation .color>div>span {
            padding-left: 2.13rem;
        }

        .infomation .size>span:first-child {
            margin-right: 0;
        }

        .detail-content-right>.infomation>div>span {
            padding: 0;
        }

        .detail-content-right>.infomation>div span>strong {
            margin-right: 2.13rem;
        }

        .detail-content-right>.infomation {
            margin-top: 3.2rem;
            margin-bottom: 6.4rem;
        }

        #souvernir {
            margin-bottom: 16rem;
        }

        .box-btn {
            margin-bottom: 0 !important;
        }

        .thumb-right .default>div:nth-child(2)>span {
            font-size: 4.26667rem;
            margin-right: 1.6rem;
        }

        .thumb-right .default>div:nth-child(2)>svg {
            width: 5.33333rem;
            height: 5.33333rem;
        }

        .detail-content-right .popup_size_mb {
            display: flex;
            flex-direction: column;
            border: 1px solid #262626;
            width: 85%;
            position: fixed;
            z-index: 10;
            background-color: #fff;
            transition: all 0.3s;
            opacity: 0;
            visibility: hidden;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        #souvernir .table-cate:before {
            display: none;
        }

        .category_item_slide .swiper-slide>div:nth-child(2)>span:first-child,
        .category_item_slide .swiper-slide>div:nth-child(2)>span:last-child {
            font-size: 3.73333rem;
            letter-spacing: 0.03733rem;
        }

        .category_item_slide .swiper-slide>div:nth-child(3) {
            padding: 3.2rem;
        }

        .category_item_slide .swiper-slide>div:nth-child(3)>span:first-child {
            font-size: 3.73333rem;
            letter-spacing: 0.03733rem;
        }

        .category_item_slide .swiper-slide>div:nth-child(3)>span:last-child {
            font-size: 3.73333rem;
            letter-spacing: 0.03733rem;
        }
    }

    .category_item_slide .swiper-slide>div:last-child {
        width: 100%;
    }
	
	@media screen and (min-width: 768px) and (max-width: 1023px){
		#souvernir .banner .banner-content>p,
		#souvernir .categories .title>span,
		.category_item_slide .swiper-slide>div:nth-child(3)>span:first-child,
		.detail-content-right>p{
			font-size: 1.3rem;
		}
		#souvernir .table-cate .category-item.active>span, #souvernir .table-cate .category-item:hover>span,
		.swiper-slide .color>div>span, .swiper-slide .color>div>span,
		.detail-content-right>.infomation>div span{
			font-size: 1rem;
		}
	}
</style>

<div id="souvernir">
    <section class="banner banner-trigger">
        <div class="banner-content">
            <h1>SOUVERNIR SHOP</h1>
            <p class="description">
                Discover the warmth of hospitality and the charm of a local experience. Nestled in the heart of Vietnam, our store offers a unique blend of comfort and cultural immersion, providing guests with an authentic taste
            </p>
        </div>
        <div class="overlay-banner"></div>
        <img src="<?php the_field('banner_image'); ?>" alt="banner" class="banner">
    </section>
    <main>
        <section class="categories">
            <div class="title">
                <span><a href="/">Vietnam Motorbike Tour Expert &nbsp; /</a></span>
                <span>&nbsp; Souvernir shop</span>
            </div>
            <div class="table-cate">
                <span>
                    CATEGORIES
                </span>
                <?php
                $terms = get_terms(array('taxonomy' => 'souvernir-category', 'hide_empty' => false));

                foreach ($terms as $cat) {

                    $slug = $cat->slug;
                    $id =  $cat->term_id;

                    $counts = $cat->count;
                    $slugs = [];
                    $slugs[] = $slug;
                    $term_image = get_field('image_cate', 'souvernir-category_' . $cat->term_id);
                ?>

                    <div class="category-item" data-item="<?php echo $slug; ?>">
                        <img src="<?php echo $term_image; ?>" alt="jesey">
                        <span><?php echo $cat->name . "(" . $counts . ")" ?> </span>
                    </div>
                <?php  } ?>
            </div>

            <?php
            foreach ($terms as $cat) {
                $slug = $cat->slug;
            ?>
                <div class="souverni_slide">

                    <div class="swiper category_item_slide">
                        <div class="swiper-wrapper">
                            <?php echo do_shortcode("[souvernir_slide item=$slug]"); ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <!-- 					<div class="btn-next-item">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
							<path d="M17.5 9.99967L13.3333 5.83301M17.5 9.99967L13.3333 14.1663M17.5 9.99967H2.5" stroke="#262626" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
						</svg>
					</div>
					<div class="btn-prev-item">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
							<path d="M2.5 9.99967L6.66667 5.83301M2.5 9.99967L6.66667 14.1663M2.5 9.99967H17.5" stroke="#262626" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
						</svg>
					</div> -->
        </section>
        <?php foreach ($terms as $cat) {
            $slug = $cat->slug;
        ?>
            <?php echo do_shortcode("[souvernir_slide_click item=$slug]"); ?>

        <?php } ?>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
const categoryItemSlideSwiper = document.querySelectorAll('.category_item_slide')
categoryItemSlideSwiper.forEach((item, index) => {
    var newSwiper = new Swiper(item, {
        slidesPerView: 2.2,
        spaceBetween: 8,
        navigation: {
            nextEl: ".btn-next-item",
            prevEl: ".btn-prev-item",
        },
        breakpoints: {
            768: {
                slidesPerView: 4,
                spaceBetween: 24,
            }
        }
    });
})

const listThumbDetail = document.querySelectorAll(".slide-thumbs .swiper-slide")
listThumbDetail.forEach((item, index) => {
    item.addEventListener("click", () => {
        //                 slide_thumbs.slideToLoop(index)
        //                 detail_item_slide.slideToLoop(index)
    })
})

const textChart = document.querySelectorAll(".infomation .size > span:last-child")
textChart.forEach((item, index) => {
    item.addEventListener(('click'), () => {
        item.querySelector(".detail-content-right .popup_size").style.opacity = '1'
        item.querySelector(".detail-content-right .popup_size").style.visibility = 'visible'
        document.querySelectorAll(".popup_size_box")[index].style.opacity = '1'
        document.querySelectorAll(".popup_size_box")[index].style.visibility = 'visible'
    })
    window.addEventListener(('click'), (e) => {
        document.querySelectorAll(".popup_size_box").forEach((itm, indx) => {
            if (e.target === itm) {
                if (window.innerWidth < 768) {
                    document.querySelectorAll(".detail-content-right .popup_size_mb")[indx]
                        .style.opacity = '0'
                    document.querySelectorAll(".detail-content-right .popup_size_mb")[indx]
                        .style.visibility = 'hidden'
                    itm.style.opacity = '0'
                    itm.style.visibility = 'hidden'
                } else {
                    document.querySelectorAll(".detail-content-right .popup_size")[indx].style
                        .opacity = '0'
                    document.querySelectorAll(".detail-content-right .popup_size")[indx].style
                        .visibility = 'hidden'
                    itm.style.opacity = '0'
                    itm.style.visibility = 'hidden'
                }
            }
        })
    })
})


const btn_chart_mb = document.querySelectorAll(".size-chart-mb")
btn_chart_mb.forEach((item, index) => {
    item.addEventListener('click', () => {
        item.querySelector(".detail-content-right .popup_size_mb").style.opacity = '1'
        item.querySelector(".detail-content-right .popup_size_mb").style.visibility = 'visible'
        document.querySelectorAll(".popup_size_box")[index].style.opacity = '1'
        document.querySelectorAll(".popup_size_box")[index].style.visibility = 'visible'
    })
})


const listCateSour = document.querySelectorAll(".table-cate .category-item");
const listCateName = document.querySelectorAll(".table-cate .category-item > span");

listCateName.forEach((item, index) => {
    item.addEventListener("click", () => {
        listCateSour.forEach((item) => {
            item.classList.remove("active")
        })
        listCateSour[index].classList.add("active");
    });
});

const categoryItem = document.querySelectorAll(".category-item")
const categoryItemSlide = document.querySelectorAll(".souverni_slide")
const categoryItemSlideChild = document.querySelectorAll(".category_item_slide .swiper-slide")
const detailCateItem = document.querySelectorAll(".detail-cate-item")
detailCateItem.forEach((item, index) => {
    if (window.innerWidth >= 767) {
        item.querySelector('.thumb-right .default>div:nth-child(2)>span').innerText = '+' + (item
            .querySelectorAll('.slide-thumbs .swiper-slide').length - 2);
    } else {
        item.querySelector('.thumb-right .default>div:nth-child(2)>span').innerText = '+' + (item
            .querySelectorAll('.slide-thumbs .swiper-slide').length - 3);
    }
    let slide_thumbs = new Swiper(item.querySelector('.slide-thumbs'), {
        loop: true,
        breakpoints: {
            768: {
                slidesPerView: 2,
                direction: "vertical",
            },
            0: {
                slidesPerView: 3,
            },
        },
        freeMode: true,
        watchSlidesProgress: true,
    })

    let detail_item_slides = new Swiper(item.querySelector('.detail_item_slide'), {
        slidesPerView: 1,
        navigation: {
            nextEl: ".btn-next-detail-item",
            prevEl: ".btn-prev-detail-item",
        },
        loop: true,
        thumbs: {
            swiper: slide_thumbs,
        },
    });
})
if (categoryItem[0]) {
    categoryItem[0].classList.add('active')
}
if (categoryItemSlide[0]) {
    categoryItemSlide[0].classList.add('active')
}
if (detailCateItem[0]) {
    detailCateItem[0].classList.add('active')
}
let cateClicked = []
categoryItem.forEach((item, index) => {
    cateClicked[index] = false
    if (index == 0) {
        cateClicked[index] = true;
    }
    item.addEventListener('click', () => {
        item.classList.add('active')
        categoryItemSlide[index].classList.add('active')
        // 				if(categoryItemSlide[index].querySelector('.swiper-slide')[0]){
        // 					categoryItemSlide[index].querySelector('.swiper-slide')[0].classList.add('active')
        // 				}
        if (!cateClicked[index]) {
            if (categoryItemSlide[index].querySelectorAll(".swiper-slide")[0]) {
                categoryItemSlide[index].querySelectorAll(".swiper-slide")[0].click();
            } else {
                const listS = document.querySelectorAll(".detail-cate-item")
                listS.forEach((item) => {
                    item.classList.remove("active")
                })
            }
            cateClicked[index] = true;
        }
        for (let i = 0; i < categoryItem.length; i++) {
            if (i != index) {
                categoryItemSlide[i].classList.remove('active')
                categoryItem[i].classList.remove('active')
                cateClicked[i] = false;
            }
        }
    })
})
categoryItemSlideChild.forEach((item, index) => {
    item.addEventListener('click', () => {
        detailCateItem[index].classList.add('active')
        for (let i = 0; i < categoryItem.length; i++) {
            if (i != index) {
                detailCateItem[i].classList.remove('active')
            }
        }
    })
})
</script>
<?php
get_footer();
?>