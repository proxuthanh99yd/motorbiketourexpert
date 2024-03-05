<?php
/*
Template Name: Custom Homepage
*/
get_header();
$year = intval(date("Y"));
// wp_enqueue_style('homepage', get_theme_file_uri() . '/assets/css/customHomepage.css');

ksort($_GET);

$vpc_TxnResponseCode = isset($_GET["vpc_TxnResponseCode"]) ? $_GET["vpc_TxnResponseCode"] : '';
$message = isset($_GET["vpc_Message"]) ? $_GET["vpc_Message"] : '';
$orderInfo = isset($_GET["vpc_OrderInfo"]) ? $_GET["vpc_OrderInfo"] : '';
$vpc_Amount = isset($_GET["vpc_Amount"]) ? $_GET["vpc_Amount"] : '';
$email = isset($_GET["email"]) ? $_GET["email"] : '';
$web = "https://motorbike.okhub-tech.com";


$subject = "Thông Báo Đặt Tour Thành Công";

$messages = '
<!DOCTYPE html>
<html>
<head>
<title>Your Order Confirmation</title>
</head>
<body>
<h1>Thank you for your order!</h1>
<p>This email confirms your recent order from '.$email.'.</p>
<p>Your order details:</p>
<ul>
  <li>Order number: '.$orderInfo.'</li>
  <li>Total amount:'.$vpc_Amount.'</li>
</ul>
<p>We will process your order and ship it out as soon as possible. You will receive a shipping notification with tracking information once your order has shipped.</p>
<p>If you have any questions about your order, please don\'t hesitate to contact us.</p>
<p>Sincerely,</p>
<p>'.$web.' Team</p>
</body>
</html>';
$headers = array('Content-Type: text/html; charset=UTF-8');
wp_mail( $email, $subject, $messages, $headers);

?>
<style>
	.hidden-h1 {
  transform: translateY(-500%);
  position: absolute;
  top: 0;
  left: 0;
}

.destination-bar {
  margin: 0 0.25rem;
}
.tourList .tour-item-btn>button a svg {
	width: 1rem;
	height: 1rem;
	display: none;
}
.tour-item-btn>button:nth-child(2):hover a svg {
	display: block;
}
.homepage-banner {
  position: relative;
	background: #000;
}
.homepageBannerSwiper {
  height: 100vh;
}
.homepageBannerSwiper video {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.homepageBannerSwiper
  .swiper-button-next:a.best-vietname-mb
  > .best-contentfter {
  display: none;
}
.homepageBannerSwiper .swiper-button-prev:after {
  display: none;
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
  left: 0;
}
.homepageBannerSwiper .swiper-button-next:hover,
.homepageBannerSwiper .swiper-button-prev {
  transition: all 300ms;
}
.homepageBannerSwiper .swiper-button-next:hover svg path,
.homepageBannerSwiper .swiper-button-prev svg path {
  transition: all 300ms;
}
.homepageBannerSwiper .swiper-button-next:hover,
.homepageBannerSwiper .swiper-button-prev:hover {
  background: #262626;
}
.homepageBannerSwiper .swiper-button-next:hover svg path,
.homepageBannerSwiper .swiper-button-prev:hover svg path {
  stroke: #fff;
}
.homepageBannerSwiper .swiper-button-next,
.homepageBannerSwiper .swiper-button-prev {
  width: 3rem;
  height: 3rem;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: rgba(0, 0, 0, 0.4);
  border-top-left-radius: 50%;
  border-bottom-left-radius: 50%;
}

.homepageBannerSwiper .swiper-button-next {
  right: 0;
}
.homepageBannerSwiper .swiper-button-prev {
  left: 0;
  transform: scaleX(-1);
}
.homepageBannerSwiper .swiper-button-next svg,
.homepageBannerSwiper .swiper-button-prev svg {
  width: 1.5rem;
  height: auto;
}

.homepageBannerSwiper .swiper-button-prev svg {
  transform: scaleX(-1);
}

.banner-search-tour-input {
  padding: 1rem;
  border: 1px solid #fff;
  background: rgba(0, 0, 0, 0.65);
  backdrop-filter: blur(2.5px);
  width: 19.09375rem;
  height: 5.3125rem;
  position: relative;
  transition: all 300ms;
}
.banner-search-tour-input:nth-child(1) {
  z-index: 5;
}
.banner-search-tour-input:nth-child(2) {
  z-index: 4;
}
.banner-search-tour-input:nth-child(3) {
  z-index: 3;
}
.banner-search-tour-input:nth-child(4) {
  z-index: 2;
}
.banner-search-tour-input:hover {
  background: #fff;
}
.banner-search-tour-input-title {
  display: flex;
  align-items: center;
}
.banner-search-tour-input-title img {
  width: auto;
  height: 1.25rem;
}
.banner-search-tour-input-title > img:nth-child(2) {
  display: none;
}
.banner-search-tour-input-title span {
  color: #f1f1f1;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 500;
  line-height: 120%; /* 1.05rem */
  letter-spacing: 0.00875rem;
  margin-left: 0.5rem;
  transition: all 300ms;
}
.banner-search-tour-input:hover .banner-search-tour-input-title span {
  color: rgba(38, 38, 38, 0.6);
}
.banner-search-tour-input:hover
  .banner-search-tour-input-title
  > img:nth-child(1) {
  display: none;
}
.banner-search-tour-input:hover
  .banner-search-tour-input-title
  > img:nth-child(2) {
  display: block;
}
.banner-search-tour-input-label {
  cursor:pointer;
  color: #fff;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.05rem */
  letter-spacing: 0.00875rem;
  margin-top: 0.75rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  transition: all 300ms;
}
.banner-search-tour-input:hover .banner-search-tour-input-label {
  color: #262626;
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
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.05rem */
  background: #fff;
  border: 0px;
  cursor: pointer;
  transition: all 300ms;
}
.banner-button-search-tour:hover {
  background: #e35c13;
  color: #fff;
}
.banner-search-tour {
  position: absolute;
  bottom: 1.94rem;
  z-index: 2;
  display: flex;
  left: 50%;
  transform: translateX(-50%);
}
.banner-search-tour-input-choose {
  position: absolute;
  left: 0;
  width: 100%;
  z-index: 10;
  visibility: hidden;
  opacity: 0;
  padding: 0.5rem;
  background: #fff;
  transition: all 300ms;
  box-shadow: 0 0 10px rgba(0,0,0,0.3);
}
.banner-search-tour-input-choose li {
	cursor: pointer;
}
.banner-search-tour-input-choose div {
  color: #000000;
  font-family: Trip Sans;
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.05rem */
  letter-spacing: 0.00875rem;
  list-style-type: none;
}
.topheader .swiper-wrapper {
  transition-timing-function: ease;
  color: #fff;
  padding: 0;
  margin: 0;
}
.top-banner {
  position: absolute;
  top: 5rem;
  width: 100%;
  z-index: 3;
}
.topheader .swiper-slide {
  color: rgba(255, 255, 255, 0.53);
  font-family: "Trip Sans";
  font-size: 3rem;
  font-style: normal;
  font-weight: 900;
  line-height: 120%; /* 3.6rem */
  letter-spacing: 0.09rem;
}

/* why we are */
.why-we-are {
  padding: 6.25rem 0;
}
.why-we-are-title {
  color: #1a1a1a;
  text-align: center;
}
.why-we-are-list {
  display: flex;
  justify-content: space-between;
  margin-top: 2.5rem;
}
@media screen and (max-width: 767px) {
  .why-we-are-list {
    margin-top: 8.53rem;
  }
  .why-we-are-item:nth-child(n + 3) {
    padding-top: 6.4rem !important;
  }
}
.why-we-are-item {
  width: 10.6875rem;
  display: flex;
  flex-direction: column;
  align-items: center;
}
.why-we-are-item-title {
  color: #262626;
  text-align: center;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.05rem */
  letter-spacing: 0.00875rem;
}
.why-we-are-item-img {
  width: auto;
  height: 3.55381rem;
  margin-top: 1rem;
}
.why-we-are-item-line {
  height: 0.1875rem;
  width: 0.6875rem;
  background: #222;
  margin-top: 1rem;
}
.why-we-are-item-description {
  color: #262626;
  text-align: center;
  font-family: "Trip Sans";
  font-size: 0.75rem;
  font-style: normal;
  font-weight: 400;
  line-height: 120%; /* 0.9rem */
  letter-spacing: 0.00375rem;
  margin-top: 1rem;
}
.why-we-are button {
  display: flex;
  width: 8.6875rem;
  height: 2.75rem;
  padding: 0.625rem 1.25rem;
  justify-content: center;
  align-items: center;
  background: #f96515;
  border: 0px;
  color: #fff;
  text-align: center;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.05rem */
  margin: 0 auto;
  margin-top: 2rem;
  text-transform: uppercase;
}

/* about-mte */
.about-mte {
  padding-top: 3.75rem;
  padding-bottom: 35.75rem;
  background: url("https://motorbiketourexpert.com/wp-content/uploads/2023/11/footerBg.jpg");
  background-position: center center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
}
/* .about-mte>div:not(.about-mte-overlay){
    position: relative;
    z-index: 2;
} */
.about-mte-overlay {
  position: absolute;
  width: 100%;
  height: 100%;
  top: 0;
  left: 0;
  z-index: 0;
  background: linear-gradient(
    180deg,
    rgba(0, 0, 0, 0.8) 52.84%,
    rgba(255, 89, 0, 0.8) 75.09%
  );
}
.about-mte-expert > div:nth-child(1) {
  display: flex;
  justify-content: space-between;
  position: relative;
}
.about-mte-left {
  width: 50rem;
}
.about-mte-right {
  width: 30.92744rem;
}
.about-mte-heading {
  display: flex;
  justify-content: space-between;
}
.about-mte-title {
  width: 29.125rem;
  color: #fff;
}
.about-mte-btn {
  display: flex;
}
.about-button-primary {
  display: flex;
  color: #262626;
  background: #fff;
  border: 0px;
  width: 10.125rem;
  height: 3.0625rem;
  padding: 1rem 2rem;
  justify-content: center;
  align-items: center;
}
.about-button-secondary {
  display: flex;
  color: #fff;
  background: transparent;
  border: 1px solid #fff;
  width: 10.125rem;
  height: 3.0625rem;
  justify-content: center;
  align-items: center;
  transition: all 300ms;
}
.about-button-secondary svg {
  width: 1rem;
  height: auto;
  margin-left: 0.5rem;
}
.about-button-secondary path {
  transition: all 300ms;
}
.about-button-secondary:hover {
  color: #262626;
  background: #fff;
  border-left: 1px solid #222;
}
.about-button-secondary:hover svg path {
  stroke: #262626;
}
.about-mte-vid {
  width: 49.6875rem;
  height: 27.90331rem;
  background: #fff;
  padding: 0.05rem;
  margin-top: 0.69rem;
}
.about-mte-vid iframe {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.about-mte-right {
  width: 30.92744rem;
}
.about-mte-right img {
  width: 100%;
}
.about-mte-description {
  position: relative;
  margin-top: -6.5rem;
  width: 46.0625rem;
  overflow: hidden;
  background: linear-gradient(
    90deg,
    rgba(0, 0, 0, 0.7) 2.54%,
    rgba(0, 0, 0, 0) 43.65%
  );
  backdrop-filter: blur(4.5px);
  transition: all 300ms;
}
.about-mte-description:hover {
  width: 100%;
}
.about-mte-description-wrapper {
  padding: 1rem;
  width: 87.5rem;
  display: flex;
  flex-wrap: nowrap;
  justify-content: space-between;
  border: 1px solid rgba(242, 242, 242, 0.4);
  transition: all 300ms;
}
.about-mte-description-item {
  width: 28rem;
  flex-shrink: 0;
  display: flex;
  align-items: center;
}
.about-mte-description-item p {
  color: #f1f1f1;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 400;
  line-height: 150%; /* 1.3125rem */
  letter-spacing: 0.00219rem;
}
.about-mte-description-item:not(:first-child) p {
  background: linear-gradient(90deg, #f1f1f1 0%, rgba(241, 241, 241, 0) 57.14%);
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}
.about-mte-description-item svg {
  width: 2rem;
  height: auto;
  flex-shrink: 0;
  margin-left: 0.69rem;
}
.about-mte-description-overlay {
  /* background: linear-gradient(90deg, #F1F1F1 0%, rgba(241, 241, 241, 0.00) 57.14%);
    background: linear-gradient(90deg, #F1F1F1 0%, rgba(241, 241, 241, 0.00) 57.14%);
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    position: absolute;
    height: 100%;
    width: 26.25rem;
    top: 0;
    right: -10rem; */
}
.about-mte-description:hover .about-mte-description-wrapper {
  background: #1a1a1a;
}
	@media screen and (min-width: 768px){
		.about-mte-description:hover .about-mte-description-item:not(:first-child) p {
		  color: #f1f1f1;
		  background: none;
		  -webkit-text-fill-color: #f1f1f1;
		  -webkit-background-clip: text;
		}
	}
.aboutTextInfinite {
  margin-top: 5.5rem;
}
.aboutTextInfinite .swiper-wrapper {
  transition-timing-function: linear;
  padding: 0;
  margin: 0;
}
.aboutTextInfinite .swiper-slide {
  color: #fff;
  font-family: "Trip Sans";
  font-size: 6rem;
  font-style: normal;
  font-weight: 900;
  line-height: 100%; /* 6rem */
  letter-spacing: 0.18rem;
}

.most-popular-tour {
  margin-top: -38rem;
}
.ppTours {
  margin-top: 1.19rem;
}
.popularTours {
  padding-bottom: 2rem;
}
.popularTours .swiper-slide {
  display: flex;
}
.popularTours .main-picture {
  width: 54.875rem;
  height: 35.1875rem;
  position: relative;
  flex-shrink: 0;
  position: relative;
}
.popularTours .main-picture img {
  position: absolute;
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: 1;
  transition: all 300ms;
}

.popularTours .tour-info {
  width: calc(100% - 54.875rem);
  background: #1d1d1d;
  backdrop-filter: blur(2px);
  padding: 1.5rem;
  z-index: 10;
}
.tour-info-thumbs {
  display: flex;
}
.tour-info-thumbs > div {
  position: relative;
  width: 8.625rem;
  height: 6.82813rem;
  padding: 1.05rem 0.25rem;
}
.tour-info-thumbs > div::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: url("https://motorbiketourexpert.com/wp-content/uploads/2023/11/film.svg");
  background-size: 100%;
  background-repeat: no-repeat;
  opacity: 0.11;
  transition: all 300ms;
}
.tour-info-thumbs > div:hover::before,
.tour-info-thumbs > div.active::before {
  opacity: 1;
}
.tour-info-thumbs > div > img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.tour-info-thumbs > div:not(:first-child) {
  margin-left: 1.88rem;
}
.amazing-destination-btn {
  position: absolute;
  right: 1.37rem;
  bottom: 1.62rem;
  opacity: 0;
  transition: all 300ms;
}
.amazing-destination-btn svg {
  width: 1.5rem;
  height: auto;
}
.tour-info-title {
  width: 100%;
  color: #fff;
  font-family: "Trip Sans";
  font-size: 1.25rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.5rem */
  margin-top: 0.98rem;
  padding-bottom: 0.75rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.4);
}
.tour-info-title a {
  color: #fff;
}
.tour-info-price {
  color: #fff;
  text-align: center;
  font-family: "Trip Sans";
  font-size: 1.25rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.5rem */
  display: flex;
  align-items: center;
  border-bottom: 1px solid rgba(255, 255, 255, 0.4);
  padding-bottom: 0.75rem;
  margin-top: 0.81rem;
}
.tour-info-detail {
  padding-bottom: 0.75rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.4);
  margin-top: 0.75rem;
}
.tour-info-price span {
  font-size: 2rem;
  letter-spacing: 0.005rem;
  margin-left: 0.75rem;
}
.tour-info-detail > .tour-info-detail-item:not(:first-child) {
  margin-top: 0.63rem;
}
.tour-info-detail > .tour-info-detail-item:nth-child(3) {
  position: relative;
}
.tour-info-detail-item {
  display: flex;
  align-items: center;
  width: fit-content;
}
.tour-info-detail-item > img {
  width: auto;
  height: 1rem;
  margin-right: 0.25rem;
}
.tour-info-detail-item > span {
  color: #f1f1f1;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 400;
  line-height: 120%; /* 1.05rem */
  letter-spacing: 0.00875rem;
  display: flex;
}
.tour-info-detail-item > span:nth-child(3) {
  font-weight: 700;
  margin-left: 0.25rem;
  display: flex !important;
}
.tour-info-description p {
  color: #f1f1f1;
  font-size: 0.875rem;
  line-height: 150%; /* 1.3125rem */
  letter-spacing: 0.00219rem;
  margin-top: 0.81rem;
}
.tour-info-btn {
  margin-top: 1.56rem;
  display: flex;
}
.tour-btn-primary {
  width: 15.1875rem;
  height: 2.75rem;
  justify-content: center;
  align-items: center;
  flex-shrink: 0;
  background: #fff;
  border: 0px;
  transition: all 300ms;
}
.tour-btn-secondary {
  width: 7.375rem;
  height: 2.75rem;
  justify-content: center;
  align-items: center;
  border: 1px solid #fff;
  background: transparent;
  color: #fff;
  display: flex;
  align-items: center;
  transition: all 300ms;
}
.tour-btn-primary:hover {
  background: #e35c13;
  color: #fff;
}
.tour-btn-secondary svg {
  width: 1rem;
  height: auto;
  flex-shrink: 0;
  margin-left: 0.5rem;
}
.tour-btn-secondary:hover {
  background: #e35c13;
  color: #fff;
  border: 0px;
}
.tour-info-detail-item button {
  width: 2rem;
  height: 2rem;
  border-radius: 50%;
  display: inline-flex;
  justify-content: center;
  align-items: center;
  margin-left: 0.5rem;
  border: 0px;
  position: relative;
  background: #ffffff;
  padding: 0;
  z-index: 1;
}
.tour-destination-popup {
  background: rgba(255, 255, 255, 0.9);
  backdrop-filter: blur(5px);
  padding: 1rem;
  position: absolute;
  visibility: hidden;
  opacity: 0;
  right: 1rem;
  bottom: 1rem;
  transition: all 300ms;
  z-index: 10;
  width: fit-content;
}

.tour-destination-popup h3 {
  color: #262626;
  font-family: "Trip Sans";
  font-size: 1.25rem;
  font-style: normal;
  font-weight: 700;
  line-height: 100%;
}

.tour-destination-popup img {
  width: 100%;
  height: 0.1875rem;
}
.tour-destination-popup ol {
/*   width: fit-content;
  display: grid;
  padding-left: 1rem;
  max-height: 10rem;
  grid-template-columns: 1fr 1fr 1fr; */
	display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    list-style-type: none;
}

/* .tour-destination-popup ol::before {
  content: "";
  grid-column: 1;
  width: 0px;
  grid-row: 1 /5;
} */

.tour-destination-popup ol li {
  color: #262626;
  font-size: 0.875rem;
  line-height: 150%; /* 1.3125rem */
  letter-spacing: 0.00219rem;
/*   min-width: 9rem; */
  margin-bottom: 0.5rem;
}

.tour-info-detail-item button:hover + .tour-destination-popup {
  opacity: 1;
  visibility: visible;
}
.tour-item-price {
  color: #6a6a6a;
  font-family: "Trip Sans";
  font-size: 1rem;
  font-style: normal;
  font-weight: 500;
  line-height: 120%; /* 1.2rem */
  letter-spacing: 0.0125rem;
  padding-bottom: 0.75rem;
  border-bottom: 1px solid #c5c5c5;
  display: flex;
  align-items: center;
  width: 18.75rem;
  margin: 0 auto;
  margin-top: 1rem;
}
.tour-item-price span {
  color: #f96515;
  font-family: "Trip Sans";
  font-size: 1.25rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.5rem */
  margin-left: 0.25rem;
}
.tour-item-btn {
  width: 100%;
  display: flex;
  height: 3rem;
  background: #fff;
  border: 1px solid #c5c5c5;
  /*     border-top: 0px; */
  position: relative;
}
.tour-item-btn > button {
  width: 17.75rem;
  border: 0px;
  background: #fff;
  transition: all 300ms;
}
.tour-item-btn > button:hover {
  background: #e35c13;
}
.tour-item-btn > button a {
  color: #1d1d1d;
}
.tour-item-btn > button:hover a {
  color: #fff;
}
.tour-item-btn > div {
  display: flex;
  flex-grow: 1;
  align-items: center;
  justify-content: center;
  border-left: 1px solid #c5c5c5;
  cursor: pointer;
  transition: all 300ms;
}
.tour-item-btn > div svg {
  width: 1.3125rem;
  height: auto;
}

.tour-item-btn > div svg path {
  transition: all 300ms;
}

.tour-info-detail-item button svg {
  width: 1.5rem;
  height: auto;
}
.ppTours .swiper-button-next:after,
.ppTours .swiper-button-prev:after {
  display: none;
}
.ppTours .swiper-button-next,
.ppTours .swiper-button-prev {
  width: 3rem;
  height: 3rem;
  border-radius: 50%;
  background: #fff;
  backdrop-filter: blur(2px);
  display: flex;
  justify-content: center;
  align-items: center;
  transition: all 300ms;
}

.ppTours .swiper-button-next {
  right: -1.5rem;
}

.ppTours .swiper-button-prev {
  left: -1.5rem;
}
.ppTours .swiper-button-next svg,
.ppTours .swiper-button-prev svg {
  width: 1.5rem;
}
.ppTours .swiper-button-next path,
.ppTours .swiper-button-prev path {
  transition: all 300ms;
}
.ppTours .swiper-button-next:hover,
.ppTours .swiper-button-prev:hover {
  background: #f96515;
}
.ppTours .swiper-button-next:hover svg path,
.ppTours .swiper-button-prev:hover svg path {
  stroke: #fff;
}

.ppTours {
  position: relative;
}
.popularTours .swiper-pagination {
  bottom: 0px;
}
.popularTours .swiper-pagination .swiper-pagination-bullet {
  width: 4.90278rem;
  height: 0.25rem;
  background: #cbcbcb;
  border-radius: 0%;
  opacity: 1;
}
.popularTours
  .swiper-pagination
  .swiper-pagination-bullet.swiper-pagination-bullet-active {
  background: #f96515;
}
.ppTour-tripad-logo {
  position: absolute;
  width: 8.5rem;
  z-index: 2;
  right: 28.5rem;
  top: -4rem;
}

/* tourList */

.tourList-title-mb {
  display: none;
}
.tourList {
  margin-top: 6.25rem;
}
.tourList-category {
  width: 95.5rem;
  padding-left: 4rem;
  margin: 0 auto;
  display: flex;
  justify-content: space-between;
  position: relative;
}
.tourList-category-left {
  width: 17.1875rem;
}
.tourList-category-title {
  color: #1a1a1a;
}
.tourList-category-left-container {
  margin-top: 2rem;
  display: flex;
  justify-content: space-between;
}
.tourList-category-short-description {
  width: 15.375rem;
}
.tourList-category-short-description > div {
  padding: 0.75rem;
  border: 1px solid rgba(197, 197, 197, 0.4);
}
.tourList-category-short-description > div p {
  color: #454545;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 400;
  line-height: 120%; /* 1.05rem */
  letter-spacing: 0.00875rem;
  margin-bottom: 1rem;
}
.tourList-category-short-description > div > div {
  padding-top: 1.5rem;
  border-top: 1px solid rgba(197, 197, 197, 0.4);
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.tourList-category-short-description > div > div span:last-child {
  align-self: self-end;
}
.tourList-category-short-description > div > div:nth-child(2) {
  margin-bottom: 1rem;
}
.tourList-category-short-description a {
  border: 1px solid #f96515;
  background: #f96515;
  width: 100%;
  height: 2.75rem;
  color: #fff;
}
.tourListSwiper {
  width: 72.5rem;
}
.tourListSwiper .swiper-wrapper {
  position: unset;
}
.tourList-slide-info-img {
  width: 100%;
  height: 14.9375rem;
  overflow: hidden;
  position: relative;
}
.tourList-slide-info-img > img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transform: scale(1);
  transition: all 300ms;
}
.tourList-swiper-info {
  width: 46.125rem;
  height: fit-content;
  position: absolute;
  bottom: 0;
  left: calc(50% + 15rem);
  transform: translateX(-50%);
  z-index: 0;
}

.tourList-slide-info-img-hover-mb {
  display: none;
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
  color: white;
}

.tourList-slide-info-img-hover::after {
  content: "";
  width: 100%;
  height: 100%;
  position: absolute;
  top: 0;
  left: 0;
  z-index: -1;
  background: rgba(0, 0, 0, 0.7);
}
.tourList-slide-info-img-hover .info-img-hover-bg {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: -2;
}

.tourList-slide-info-img-hover .info-img-hover-header {
  width: 100%;
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.info-img-hover-header .info-img-hover-header-title {
  width: 50%;
  color: #f1f1f1;
  font-family: Trip Sans;
  font-size: 1.25rem;
  font-weight: 800;
  line-height: 120%;
}

.info-img-hover-header .info-img-hover-header-price {
  width: 50%;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  justify-content: center;
}

.info-img-hover-header .info-img-hover-header-price span:nth-child(1) {
  color: #f1f1f1;
  text-align: right;
  font-family: Trip Sans;
  font-size: 1rem;
  font-weight: 500;
  line-height: 120%;
  letter-spacing: 0.0125rem;
}

.info-img-hover-header .info-img-hover-header-price span:nth-child(2) {
  color: #f96515;
  text-shadow: 0px 0px 45px #f96515;
  font-family: Trip Sans;
  font-size: 1.25rem;
  font-weight: 800;
  line-height: 120%;
}

.tourList-slide-info-img-hover .info-img-hover-header + img {
  width: 100%;
  height: 1px;
  margin-bottom: 1rem;
  object-fit: cover;
}

.tourList-slide-info-img-hover .info-img-hover-sub {
  display: flex;
  align-items: center;
  margin-bottom: 2.5rem;
}

.info-img-hover-sub .info-img-hover-sub-item {
  display: flex;
  align-items: center;
  margin-right: 2.5rem;
  color: #f1f1f1;
  font-family: Trip Sans;
  font-size: 0.875rem;
  font-weight: 400;
  line-height: 120%;
  letter-spacing: 0.00875rem;
}

.info-img-hover-sub .info-img-hover-sub-item img {
  width: 1rem;
  height: 1rem;
}

.info-img-hover-sub .info-img-hover-sub-item span:nth-child(2) {
  margin: 0 0.25rem;
}

.info-img-hover-sub .info-img-hover-sub-item span:nth-child(3) {
  font-weight: 800;
}

.info-img-hover-main {
  display: flex;
}
.info-img-hover-main .info-img-hover-main-highlight {
  padding-right: 1.5rem;
  max-width: 26rem;
}
@media screen and (max-width: 767px) {
  .info-img-hover-main .info-img-hover-main-highlight > p {
    font-size: 3.73333rem;
  }
	.tourList .tour-item-btn > button a span {
	  display: none;
	}
}



.info-img-hover-main .info-img-hover-main-destination ol {
  width: fit-content;
  display: grid;
  padding-left: 1rem;
  grid-template-columns: repeat(auto-fit, minmax(0em, max-content));
  grid-auto-flow: column;
}
.info-img-hover-main .info-img-hover-main-destination ol li {
  margin-right: 2rem;
  min-width: 7rem;
}

.info-img-hover-main .info-img-hover-main-destination ol::before {
  content: "";
  grid-column: 1;
  width: 0px;
  grid-row: 1 /9;
}
.info-img-hover-main .info-img-hover-main-highlight,
.info-img-hover-main .info-img-hover-main-destination {
  width: fit-content;
  display: flex;
  flex-direction: column;
}

.info-img-hover-main .info-img-hover-main-highlight div,
.info-img-hover-main .info-img-hover-main-destination div {
  color: #f1f1f1;
  font-family: Trip Sans;
  font-size: 0.75rem;
  font-weight: 800;
  line-height: 120%;
  letter-spacing: 0.00375rem;
  margin-bottom: 0.75rem;
  border-bottom: 1px solid #c5c5c5;
  padding-bottom: 0.75rem;
}

.info-img-hover-main .info-img-hover-main-highlight img,
.info-img-hover-main .info-img-hover-main-destination img {
  width: 100%;
  height: 3px;
  margin-bottom: 0.75rem;
  object-fit: cover;
}

.info-img-hover-main .info-img-hover-main-highlight span,
.info-img-hover-main .info-img-hover-main-destination ol li {
  color: #f1f1f1;
  font-family: Trip Sans;
  font-size: 0.875rem;
  font-weight: 400;
  line-height: 150%;
  letter-spacing: 0.00219rem;
  margin-bottom: 0.25rem;
}

.tourList-slide-info .tour-item-title {
  color: #262626;
  margin-top: 0.75rem;
  min-height: 3rem;
  padding: 0 1rem;
}
.tourListSwiper .swiper-slide > button {
  width: 100%;
  height: 2.75rem;
  color: #fff;
  background: #222;
  border: 0px;
}
.tourListSwiper .swiper-slide .tour-info-detail-item > span {
  color: #1d1d1d;
}
.tourListSwiper .swiper-slide .tour-info-detail-item > span:first-child{
	display: flex;
	flex-shrink: 0;
}
.tourList-category-short-description-item img {
  width: 1.75rem;
  margin-right: 0.75rem;
}
.tourList-category-left-container .arrow-down {
  width: auto;
  height: 21.3125rem;
}
.tour-info-list > .tour-info-detail-item:not(:first-child) {
  margin-top: 0.5rem;
}
.tour-info-list {
  padding: 0.75rem 0 1.12rem 0;
  width: 18.75rem;
  margin: 0 auto;
  margin-top: 0.75rem;
  border-top: 1px solid #c5c5c5;
}
.tourList-slide-info {
  border: 1px solid #c5c5c5;
  position: relative;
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
  transition: all 300ms;
}
.tourListSwiper {
  margin: 0;
  padding: 0 4rem;
}
.tourListSwiper:before {
  content: "";
  background: #fff;
  width: 4rem;
  height: 100%;
  position: absolute;
  top: 0;
  left: 0;
  z-index: 2;
}
.tourListSwiper:after {
  content: "";
  background: #fff;
  width: 4rem;
  height: 100%;
  position: absolute;
  top: 0;
  right: 0;
  z-index: 2;
}
.tourListSwiper .swiper-button-next {
  right: 0;
}
.tourListSwiper .swiper-button-prev {
  left: 0;
}
.tourListSwiper .swiper-button-next::after,
.tourListSwiper .swiper-button-prev::after {
  display: none;
}
.tourListSwiper .swiper-button-next svg,
.tourListSwiper .swiper-button-prev svg {
  width: 1.5rem;
}
.tourListSwiper .swiper-button-next path,
.tourListSwiper .swiper-button-prev path {
  transition: all 300ms;
}
.tourListSwiper .swiper-button-next:hover,
.tourListSwiper .swiper-button-prev:hover {
  background: #262626;
}
.tourListSwiper .swiper-button-next:hover svg path,
.tourListSwiper .swiper-button-prev:hover svg path {
  stroke: #fff;
}
.tourList-category-short-description-item span {
  color: #454545;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 400;
  line-height: 120%; /* 1.05rem */
  letter-spacing: 0.00875rem;
}
.tourList-category-short-description .year,
.tourList-category-short-description .percent {
  color: #262626;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.05rem */
  letter-spacing: 0.00875rem;
}
.tourList > .tourList-category:not(:first-child) {
  margin-top: 5rem;
}

/* customizetour */
.customize-your-tour {
  padding: 3.4rem 0;
  background: url("https://motorbiketourexpert.com/wp-content/uploads/2023/11/footerBg.jpg");
  background-position: center center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
  margin-top: 11.31rem;
}
.customize-your-tour-overlay {
  position: absolute;
  width: 100%;
  height: 100%;
  top: 0;
  left: 0;
  background: linear-gradient(
    270deg,
    rgba(0, 0, 0, 0.8) 35.92%,
    rgba(0, 0, 0, 0.43) 89%
  );
}
.customize-your-tour-text {
  position: relative;
}
.customize-your-tour-text img {
  width: auto;
  height: 0.5rem;
  margin-left: -20rem;
  margin-top: 0.56rem;
  margin-bottom: 0.56rem;
}
.customize-your-tour-text h2 {
  width: 19.4375rem;
  color: #fff;
}
.customize-your-tour-text p {
  width: 21.3125rem;
  color: #fff;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 400;
  line-height: 150%; /* 1.3125rem */
  letter-spacing: 0.00219rem;
}
.customize-your-tour .box-container {
  display: flex;
  justify-content: end;
  align-items: center;
  position: relative;
  z-index: 2;
}
.customize-your-tour button {
  width: 14.4375rem;
  height: 14.4375rem;
  background: #fff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 0px;
  margin-left: 2.06rem;
  padding: 0 2.88rem;
  transition: all 300ms;
}
.customize-your-tour button span {
  color: #262626;
  text-align: center;
  font-family: "Trip Sans";
  font-size: 1.25rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.5rem */
  text-decoration: none;
}
.customize-your-tour button:hover {
  background: #e35c13;
}
.customize-your-tour button:hover span {
  color: #fff;
}
.customize-your-tour-img-absolute {
  position: absolute;
  left: 0;
  bottom: 0;
  width: 50rem;
  z-index: 3;
}

/* amazing */
.amazing-destinations {
  margin-top: 6.25rem;
  margin-bottom: 6.25rem;
}
.amazing-destinations-title {
  color: #1a1a1a;
  text-align: center;
}
.amazing-destinations-select {
  display: flex;
  align-items: center;
  justify-content: center;
  margin-top: 2.5rem;
}
.amazing-destinations-input-title {
  color: #262626;
  font-family: "Trip Sans";
  font-size: 1.5rem;
  font-style: normal;
  font-weight: 700;
  line-height: 110%; /* 1.65rem */
  letter-spacing: 0.015rem;
}
.amazing-destinations-input-selected span {
  color: #f96515;
  font-family: "Trip Sans";
  font-size: 2rem;
  font-style: normal;
  font-weight: 900;
  line-height: 100%; /* 2rem */
  letter-spacing: 0.005rem;
  display: inline-block;
  /* width: 9.125rem; */
}
.amazing-destinations-input {
  display: flex;
  align-items: center;
  position: relative;
}
.amazing-destinations-input ul {
  width: 100%;
  padding: 1rem;
  color: #1d1d1d;
  font-family: "Trip Sans";
  font-size: 1.4rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.05rem */
  letter-spacing: 0.00875rem;
  background: #fff;
  border: 1px solid #1a1a1a;
  list-style-type: none;
  position: absolute;
  top: 100%;
  right: 0;
  opacity: 0;
  z-index: 3;
  cursor: pointer;
}
.amazing-destinations-input ul li:not(:first-child) {
  margin-top: 0.25rem;
}
.amazing-destinations-input-selected {
  margin-left: 1rem;
  border: 2px solid #f96515;
  padding: 0.62rem 1rem;
  display: flex;
  align-items: center;
  /* width: 13.625rem; */
  height: 3.25rem;
}
.amazing-destinations-input-selected svg {
  width: 2rem;
  height: auto;
}
.amazing-destinations-select > .amazing-destinations-input:not(:first-child) {
  margin-left: 1rem;
}
.amazing-destinations-input-title.experience {
  margin-left: 1rem;
}
.amazingDestinationSwiper {
  height: 35.625rem;
}
.amazing-destination-item-picture > img {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: 1;
  transition: all 300ms;
}

.amazing-destination-item-info-destination {
  display: flex;
  align-items: center;
  position: absolute;
  right: 0;
  bottom: 0;
  padding: 0.25rem 0.37rem;
  background: #fff;
}
.amazing-destination-item-info-destination span {
  display: inline-block;
  color: #262626;
  font-family: "Trip Sans";
  font-size: 0.75rem;
  font-style: normal;
  font-weight: 800;
  line-height: 120%; /* 0.9rem */
  letter-spacing: 0.00375rem;
  margin-left: 0.25rem;
}
.amazing-destination-item-info {
  width: 91.36%;
  margin: 0 auto;
  padding-bottom: 0.5rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.4);
  position: relative;
}
.amazing-destination-item-info-2 {
  margin-top: 1.25rem;
  display: flex;
  width: 91.36%;
  margin: 0 auto;
}
.amazing-destination-item-info-2 > div {
  display: flex;
  align-items: center;
}
.amazing-destination-item-info-2 > div > span {
  color: #f1f1f1;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.05rem */
  letter-spacing: 0.00875rem;
  margin-left: 0.5rem;
}
.amazing-destination-item-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 0%;
  background: linear-gradient(
    180deg,
    rgba(0, 0, 0, 0) 0%,
    rgba(0, 0, 0, 0.15) 36.12%,
    #000 100%
  );
  transition: all 300ms;
}
.amazingDestinationSwiper {
  padding-bottom: 2rem;
  margin-top: 2rem;
}
.amazingDestinationSwiper .swiper-pagination {
  bottom: 0px;
}
.amazingDestinationSwiper .swiper-pagination .swiper-pagination-bullet {
  width: 4.90278rem;
  height: 0.25rem;
  background: #cbcbcb;
  border-radius: 0%;
  opacity: 1;
}
.amazingDestinationSwiper
  .swiper-pagination
  .swiper-pagination-bullet.swiper-pagination-bullet-active {
  background: #f96515;
}
.amazingDestinationSwiper .swiper-slide {
  display: flex;
  align-items: end;
  padding-bottom: 1.72rem;
  overflow: hidden;
}
.amazingDestinationSwiper .swiper-slide > div:nth-child(3) {
  position: relative;
  z-index: 2;
}
.amazingDestinationSwiper .tour-info-thumbs {
  position: absolute;
  opacity: 0;
  top: 1rem;
  left: 1rem;
  transition: all 300ms;
}
.amazingDestinationSwiper .swiper-slide:hover .tour-info-thumbs {
  opacity: 1;
}
.amazingDestinationSwiper
  .swiper-slide:hover
  .amazing-destination-item-overlay {
  height: 50%;
}
.amazingDestinationSwiper
  .swiper-slide:hover
  .amazing-destination-item-picture
  > img {
  transform: scale(1.07);
}
.amazingDestinationSwiper .swiper-slide > div:nth-child(3) {
  width: 100%;
}
.amazingDestinationSwiper .swiper-slide:hover .amazing-destination-btn {
  opacity: 1;
}
.amazing-destination-item-info p {
  color: #fff;
  font-family: "Trip Sans";
  font-size: 1.25rem;
  font-style: normal;
  font-weight: 800;
  line-height: 120%; /* 1.5rem */
}

.amazing-destination-item-info p a {
  color: #fff;
}
.amazing-destination-item-info-2 {
  margin-top: 1.25rem;
}
.amazing-destination-item-info-2 > div:not(:first-child) {
  margin-left: 2.25rem;
}
.amazingDestinationSwiper .tour-info-thumbs > div {
  width: 7.1rem;
  height: 5.75rem;
}
.amazingDestinationSwiper .tour-info-thumbs > div:not(:first-child) {
  margin-left: 0.88rem;
}
.amazingDestinationSwiper .tour-info-thumbs > div::before {
  opacity: 0.4;
}
.amazingDestinationSwiper .tour-info-thumbs > div:hover:before {
  opacity: 1;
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
  transition: all 300ms;
}
.amazingDestinationSwiper .swiper-button-next::after,
.amazingDestinationSwiper .swiper-button-prev::after {
  display: none;
}
.amazingDestinationSwiper .swiper-button-next svg,
.amazingDestinationSwiper .swiper-button-prev svg {
  width: 1.5rem;
}
.amazingDestinationSwiper .swiper-button-next path,
.amazingDestinationSwiper .swiper-button-prev path {
  transition: all 300ms;
}
.amazingDestinationSwiper .swiper-button-next:hover,
.amazingDestinationSwiper .swiper-button-prev:hover {
  background: #262626;
}
.amazingDestinationSwiper .swiper-button-next:hover svg path,
.amazingDestinationSwiper .swiper-button-prev:hover svg path {
  stroke: #fff;
}
.amazingDestinationSwiper .tour-info-thumbs > div.active::before {
  opacity: 1;
}
.amazing-destinations > button {
  width: 8.6875rem;
  height: 2.75rem;
  border: 0px;
  margin: 0 auto;
  margin-top: 1.75rem;
  background: #f96515;
  color: #fff;
}

/* tour-guide */
.tour-guide {
  margin-top: 6.25rem;
}
.tour-guide-header {
  display: flex;
}
.tour-guide-header .section-title {
  color: #1a1a1a;
  width: 21.25rem;
  flex-shrink: 0;
  font-size: 2.25rem;
}
.tour-guide-header p:not(.section-title) {
  color: #3d3d3d;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 400;
  line-height: 150%; /* 1.3125rem */
  letter-spacing: 0.00219rem;
  flex-grow: 1;
  padding-right: 18.5rem;
  margin-left: 1rem;
}
.tour-guide-header button {
  padding: 0.62rem 1.25rem;
  background: #f96515;
  color: #fff;
  border: 0px;
  flex-shrink: 0;
  height: fit-content;
}
.tourGuideSwiper {
  width: 95.5rem;
  padding: 0 4rem;
  margin: 0 auto;
  margin-top: 1.5rem;
}
.tourGuideSwiper:before {
  content: "";
  background: #fff;
  width: 4rem;
  height: 100%;
  position: absolute;
  top: 0;
  left: 0;
  z-index: 2;
}
.tourGuideSwiper:after {
  content: "";
  background: #fff;
  width: 3.9rem;
  height: 100%;
  position: absolute;
  top: 0;
  right: 0;
  z-index: 2;
}
.tourGuideSwiper .swiper-slide {
  border: 1px solid #c5c5c5;
}
.tour-guide-picture {
  width: 100%;
  height: 20.75rem;
  position: relative;
}
.tour-guide-picture .tour-guide-popup {
  width: calc(100% - 1.5rem);
  height: calc(100% - 1.5rem);
  padding: 0.75rem;
  position: absolute;
  top: 0.75rem;
  left: 0.75rem;
  background: rgba(255, 255, 255, 0.9);
  backdrop-filter: blur(5px);
  opacity: 0;
  transition: all 0.3s;
}

.tour-guide-picture .tour-guide-popup .tour-guide-popup-header {
  color: #262626;
  font-family: Trip Sans;
  font-size: 0.875rem;
  font-weight: 500;
  line-height: 120%;
  letter-spacing: 0.00875rem;
  padding-bottom: 0.5rem;
  margin-bottom: 0.5rem;
  border-bottom: 1px solid #262626;
}

.tour-guide-picture .tour-guide-popup p {
  color: #454545;
  font-family: Trip Sans;
  font-size: 0.875rem;
  font-weight: 400;
  line-height: 150%;
  letter-spacing: 0.00219rem;
}

.tourGuideSwiper .swiper-slide:hover .tour-guide-picture .tour-guide-popup {
  opacity: 1;
}

.tour-guide-picture img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.tour-guide-name {
  color: #262626;
  font-family: "Trip Sans";
  font-size: 1.25rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.5rem */
  margin-top: 1.34rem;
  margin-bottom: 1.34rem;
  text-align: center;
}

.tour-guide-name a {
  color: inherit;
  font-family: inherit;
  font-size: inherit;
  font-style: inherit;
  font-weight: inherit;
  line-height: inherit;
}
.tour-guide-year-experience {
  padding: 0.88rem;
  border-top: 1px solid #c5c5c5;
  display: flex;
  flex-direction: column;
  align-items: center;
}
.tour-guide-year-experience img {
  width: 2rem;
}
.tour-guide-year-experience > span:nth-child(1) {
  color: #454545;
  font-family: "Trip Sans";
  font-size: 1rem;
  font-style: normal;
  font-weight: 400;
  line-height: 150%; /* 1.5rem */
  letter-spacing: 0.0125rem;
  margin-top: 0.75rem;
}
.tour-guide-year-experience > span:nth-child(2) {
  color: #262626;
  font-family: "Trip Sans";
  font-size: 1.25rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.5rem */
  letter-spacing: 0.00313rem;
  margin-top: 0.25rem;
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
  transition: all 300ms;
}
.tourGuideSwiper .swiper-button-next {
  right: 0;
}
.tourGuideSwiper .swiper-button-prev {
  left: 0;
}
.tourGuideSwiper .swiper-button-next::after,
.tourGuideSwiper .swiper-button-prev::after {
  display: none;
}
.tourGuideSwiper .swiper-button-next svg,
.tourGuideSwiper .swiper-button-prev svg {
  width: 1.5rem;
}
.tourGuideSwiper .swiper-button-next path,
.tourGuideSwiper .swiper-button-prev path {
  transition: all 300ms;
}
.tourGuideSwiper .swiper-button-next:hover,
.tourGuideSwiper .swiper-button-prev:hover {
  background: #262626;
}
.tourGuideSwiper .swiper-button-next:hover svg path,
.tourGuideSwiper .swiper-button-prev:hover svg path {
  stroke: #fff;
}

.available-join {
	display: flex;
	flex-direction: column;
  margin-top: 6.25rem;
  position: relative;
}
.available-join button a {
	width: 100%;
	height: 100%;
	display: flex;
	justify-content: center;
	align-items: center;
}
.available-join .tourList-swiper-info {
  left: 50%;
  bottom: 4.5rem;
}
.available-join > h2 {
  color: #1a1a1a;
  text-align: center;
}
.available-join > p {
  color: #3d3d3d;
  text-align: center;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 400;
  line-height: 150%; /* 1.3125rem */
  letter-spacing: 0.00219rem;
  margin-top: 0.75rem;
}
.available-join-time-heading {
  display: flex;
  justify-content: space-between;
}
.available-join-time-heading svg {
  width: 1.5rem;
  height: auto;
  margin-left: 0.5rem;
}
.available-join-time-heading span {
  color: #6a6a6a;
  display: flex;
  align-items: center;
}
.available-join-time-heading span.active {
  color: #f96515;
}
.available-join-time-list {
  margin-top: 2rem;
}
.available-join-time-list-wrapper {
  display: flex;
  justify-content: space-between;
}
.available-join-time-item {
  width: 5.5rem;
  height: 5.5rem;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  background: linear-gradient(
    180deg,
    rgb(126 126 126) 0%,
    rgba(122, 122, 122, 0) 50%
  );
  transition: all 300ms;
}
.available-join-time-item-wrapper {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  width: 5.2rem;
  height: 5.2rem;
  background: #fff;
  border-radius: 50%;
  transition: all 300ms;
}
.available-join-time-item:hover,
.available-join-time-item:hover .available-join-time-item-wrapper {
  background: #262626;
}
.available-join-time-item:hover
  .available-join-time-item-wrapper
  > div:nth-child(1) {
  color: #fff;
}
.available-join-time-item:hover circle {
  fill: #fff;
}
.available-join-time-item.active,
.available-join-time-item.active .available-join-time-item-wrapper {
  background: #262626;
}
.available-join-time-item.active
  .available-join-time-item-wrapper
  > div:nth-child(1) {
  color: #fff;
}
.available-join-time-item.active circle {
  fill: #fff;
}
.available-join-time-item-wrapper > div:nth-child(1) {
  color: #a9a9a9;
  text-align: center;
  font-family: "Trip Sans";
  font-size: 1.125rem;
  font-style: normal;
  font-weight: 500;
  line-height: 110%; /* 1.2375rem */
  letter-spacing: 0.01125rem;
}
.available-join-time-item-wrapper svg {
  width: 0.5rem;
  height: auto;
  margin-top: 0.25rem;
}
.available-join-time-item-wrapper img {
  width: auto;
  height: 1rem;
  margin-top: 0.25rem;
}
.tourToJoinSwiper {
  width: 95.5rem;
  margin: 0 auto;
  margin-top: 1.25rem;
  padding: 0 4rem;
  position: relative;
}
.tourToJoinSwiper:before {
  content: "";
  background: #fff;
  width: 4rem;
  height: 100%;
  position: absolute;
  top: 0;
  left: 0;
  z-index: 2;
}
.tourToJoinSwiper:after {
  content: "";
  background: #fff;
  width: 4rem;
  height: 100%;
  position: absolute;
  top: 0;
  right: 0;
  z-index: 2;
}
.tourToJoinSwiper .swiper-slide .tour-info-detail-item > span,
.tourToJoinSwiper .swiper-slide .tour-info-detail-item > span {
  color: #1d1d1d;
}

.tourToJoinSwiper .swiper-slide > button {
  width: 100%;
  height: 2.75rem;
  color: #fff;
  background: #222;
  border: 0px;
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
  transition: all 300ms;
}
.tourToJoinSwiper .swiper-button-next {
  right: 0;
}
.tourToJoinSwiper .swiper-button-prev {
  left: 0;
}
.tourToJoinSwiper .swiper-button-next::after,
.tourToJoinSwiper .swiper-button-prev::after {
  display: none;
}
.tourToJoinSwiper .swiper-button-next svg,
.tourToJoinSwiper .swiper-button-prev svg {
  width: 1.5rem;
}
.tourToJoinSwiper .swiper-button-next path,
.tourToJoinSwiper .swiper-button-prev path {
  transition: all 300ms;
}
.tourToJoinSwiper .swiper-button-next:hover,
.tourToJoinSwiper .swiper-button-prev:hover {
  background: #262626;
}
.tourToJoinSwiper .swiper-button-next:hover svg path,
.tourToJoinSwiper .swiper-button-prev:hover svg path {
  stroke: #fff;
}
.tourList-slide-info-date {
  padding: 0.5rem;
  background: #fff;
  position: absolute;
  top: 0;
  left: 0;
  display: flex;
  align-items: center;
}
.tourList-slide-info-date svg {
  width: 1.25rem;
  height: auto;
}
.tourList-slide-info-date span {
  color: #262626;
  text-align: center;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.05rem */
  margin-left: 0.5rem;
}
.available-join > button {
  width: 8.6875rem;
  height: 2.75rem;
  color: #fff;
  border: 0px;
  background: #f96515;
  margin: 0 auto;
  margin-top: 1.75rem;
}

/* our motorbikes */
.our-motobikes {
  margin-top: 6.25rem;
  position: relative;
}
.our-motorbikes-arrow1 {
  position: absolute;
  width: 56.1875rem;
  right: 8.5rem;
  top: 1rem;
  z-index: 0;
}
.our-motorbikes-arrow2 {
  position: absolute;
  width: 41.0625rem;
  left: 8.5rem;
  top: 2.75rem;
  z-index: 0;
}
.our-motobikes-header {
  display: flex;
  justify-content: space-between;
}
.our-motobikes-header .section-title,
.customer-satisfaction-heading .section-title{
  color: #1a1a1a;
}
.our-motobikes-header button {
  width: 8.6875rem;
  height: 2.75rem;
  background: #f96515;
  border: 0px;
  color: #fff;
}
.ourMotobikeSwiper {
  width: 95.5rem;
  margin: 0 auto;
  margin-top: 1.87rem;
  padding: 0 4rem;
  z-index: 2;
  position: relative;
}
.ourMotobikeSwiper:before {
  content: "";
  background: #fff;
  width: 4rem;
  height: 100%;
  position: absolute;
  top: 0;
  left: 0;
  z-index: 3;
}
.ourMotobikeSwiper:after {
  content: "";
  background: #fff;
  width: 3.9rem;
  height: 100%;
  position: absolute;
  top: 0;
  right: 0;
  z-index: 3;
}
.our-motobike-slide-title {
  display: flex;
  align-items: center;
  border-bottom: 1px solid #262626;
}
.our-motobike-slide-title img {
  width: 6.1875rem;
  padding: 0 1.55rem;
  height: 2.625rem;
  object-fit: contain;
}
.our-motobike-slide-title h3 {
  min-height: 6.1875rem;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #222;
  text-align: center;
  font-family: "Trip Sans";
  font-size: 1.25rem;
  font-style: normal;
  font-weight: 800;
  line-height: 120%; /* 1.5rem */
  border-left: 1px solid #262626;
  flex-grow: 1;
}
.our-motobike-slide-picture {
  width: 22.4375rem;
  height: 20.125rem;
  position: relative;
}
.our-motobike-slide-picture img {
  width: 100%;
  height: 100%;
}
.our-motobike-slide-picture > img:first-child {
  object-fit: contain;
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
  transition: all 300ms;
}
.our-motobike-slide-picture:hover .our-motobike-slide-picture-hover {
  opacity: 1;
}
.our-motobike-slide-right ul {
  list-style-type: none;
  color: #222;
  text-align: center;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.05rem */
  letter-spacing: 0.00875rem;
  flex-grow: 1;
  margin: 0;
  padding: 1rem;
}
.our-motobike-slide-right ul li {
  display: block;
  font-weight: 400;
  color: #6a6a6a;
  position: relative;
  padding-left: 1.75rem;
}

.our-motobike-slide-right ul li font:nth-child(1) {
  font-weight: 500;
  color: #222;
}
.our-motobike-slide-right ul li:not(:first-child) {
  margin-top: 0.84rem;
}
.our-motobike-slide-right ul li::before {
  content: "";
  display: inline-block;
  width: 1.25rem;
  height: 1.25rem;
  background: url("https://motorbiketourexpert.com/wp-content/uploads/2023/11/Circle_Check.svg");
  background-repeat: no-repeat;
  background-position: center center;
  background-size: contain;
  margin-right: 0.5rem;
  position: absolute;
  top: 0;
  left: 0;
}
.contact-btn {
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
.contact-btn svg {
  width: 1rem;
  height: auto;
  margin-left: 0.5rem;
}
.detail-btn {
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
.detail-btn svg {
  width: 1rem;
  height: auto;
  margin-left: 0.5rem;
}
.detail-btn path {
  transition: all 300ms;
}
.booknow-btn {
  color: #fff;
  width: 100%;
  height: 2.875rem;
  background: #222;
  border: 0px;
}
.contact-btn:hover {
  color: #fff;
  background: #222;
}
.contact-btn:hover path {
  stroke: #fff;
}
.detail-btn:hover {
  color: #fff;
  background: #222;
}
.detail-btn:hover path {
  stroke: #fff;
}
.ourMotobikeSwiper .swiper-slide {
  display: flex;
  border: 1px solid #262626;
  background: #fff;
/* 	padding: 1px; */
}
.our-motobike-slide-left {
  width: 22.4375rem;
}
.our-motobike-slide-right {
  width: calc(100% - 22.4375rem);
  border-left: 1px solid #262626;
  display: flex;
  flex-direction: column;
}
.our-motobike-btn {
  display: flex;
  flex-wrap: wrap;
}
.ourMotobikeSwiper .swiper-button-next:after,
.ourMotobikeSwiper .swiper-button-prev:after {
  display: none;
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
  transition: all 300ms;
}
.ourMotobikeSwiper .swiper-button-next {
  right: 0;
}
.ourMotobikeSwiper .swiper-button-prev {
  left: 0;
}
.ourMotobikeSwiper .swiper-button-next svg,
.ourMotobikeSwiper .swiper-button-prev svg {
  width: 1.5rem;
}
.ourMotobikeSwiper .swiper-button-next path,
.ourMotobikeSwiper .swiper-button-prev path {
  transition: all 300ms;
}
.ourMotobikeSwiper .swiper-button-next:hover,
.ourMotobikeSwiper .swiper-button-prev:hover {
  background: #f96515;
  border-color: transparent;
}
.ourMotobikeSwiper .swiper-button-next:hover svg path,
.ourMotobikeSwiper .swiper-button-prev:hover svg path {
  stroke: #fff;
}
.our-motorbikes-title2 {
  color: #1a1a1a;
  text-align: right;
  margin: 0 auto;
  margin-top: 2rem;
  width: 87.5rem;
}

/* maybe-ydk */
.maybe-ydk {
  margin-top: 6.25rem;
}
.maybe-ydk-heading {
  display: flex;
  justify-content: space-between;
}
.maybe-ydk-heading p {
  color: #1a1a1a;
}
.maybe-ydk-heading button {
  padding: 0.62rem 1.65rem;
  background: #f96515;
  color: #fff;
  border: 0px;
}
.maybe-ydk-list {
  margin-top: 1.75rem;
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  grid-template-rows: 12.76331rem 12.76331rem;
  gap: 0.125rem;
}
.maybeYdkSwiper {
  grid-area: 1/1/3/3;
  width: 100%;
}
.maybeYdkSwiper .swiper-slide,
.maybe-ydk-item {
  position: relative;
  display: flex;
  flex-direction: column;
  justify-content: space-around;
  padding: 1.5rem;
}
.maybeYdkSwiper .swiper-slide > img,
.maybe-ydk-item > img {
  position: absolute;
  width: 100%;
  height: 100%;
  top: 0;
  left: 0;
  object-fit: cover;
}
.maybeYdkSwiper .swiper-slide:before,
.maybe-ydk-item:before {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  top: 0;
  left: 0;
  object-fit: cover;
  background: linear-gradient(180deg, rgba(0, 0, 0, 0) 62.3%, #000 100%);
  z-index: 2;
}
.maybeYdkSwiper .maybeYdk-category {
  height: 19.22919rem;
  position: relative;
  z-index: 3;
}
.maybe-ydk-item .maybeYdk-category {
  height: 6.96713rem;
  position: relative;
  z-index: 3;
}
.maybeYdk-category::before {
  content: "";
  position: absolute;
  width: 0.125rem;
  height: 100%;
  top: 0;
  left: 0;
  background: linear-gradient(
    180deg,
    #fff 0.98%,
    rgba(255, 255, 255, 0) 99.32%
  );
}
.maybeYdk-category > div {
  color: #262626;
  font-family: "Trip Sans";
  font-size: 0.75rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 0.9rem */
  letter-spacing: 0.00375rem;
  padding: 0.25rem 0.38rem;
  background: rgba(255, 255, 255, 0.9);
  backdrop-filter: blur(2px);
  width: fit-content;
}
.maybeYdkSwiper .swiper-slide .maybeYdk-title {
  width: 17.125rem;
}
.maybeYdkSwiper .swiper-slide .maybeYdk-title,
.maybe-ydk-item .maybeYdk-title {
  color: #fff;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.05rem */
  letter-spacing: 0.00875rem;
  z-index: 3;
}

.maybeYdkSwiper .swiper-slide .maybeYdk-title a,
.maybe-ydk-item .maybeYdk-title a {
  color: inherit;
  font-family: inherit;
  font-size: inherit;
  font-style: inherit;
  font-weight: inherit;
  line-height: inherit;
}
.maybe-ydk-item-hover {
  background: linear-gradient(
    180deg,
    rgba(227, 92, 19, 0.6) 35.95%,
    #ca4700 100%
  );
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
.maybe-ydk-item-hover svg {
  width: 1.25rem;
  height: auto;
  position: relative;
  z-index: 4;
}
.maybe-ydk-item-hover img {
  width: 100%;
  /*     clip-path: polygon(0% 0%, 0% 0%, 0% 100%, 0% 100%); */
  transform: translatex(-100%);
  transition: all 500ms;
}
.maybeYdkSwiper .swiper-slide:hover .maybe-ydk-item-hover,
.maybe-ydk-item:hover .maybe-ydk-item-hover {
  opacity: 1;
  visibility: visible;
}
.maybeYdkSwiper .swiper-slide:hover .maybe-ydk-item-hover img,
.maybe-ydk-item:hover .maybe-ydk-item-hover img {
  /*     clip-path: polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%); */
  transform: translatex(0);
}
.maybeYdkSwiper .swiper-button-next:after,
.maybeYdkSwiper .swiper-button-prev:after {
  display: none;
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
}
.maybeYdkSwiper .swiper-button-next {
  right: 1.5rem;
  top: auto;
  bottom: 1.53rem;
  transform: translate(0);
}
.maybeYdkSwiper .swiper-button-prev {
  left: auto;
  right: 8rem;
  top: auto;
  bottom: 1.53rem;
  transform: translate(0);
}
.maybeYdkSwiper .swiper-button-next svg,
.maybeYdkSwiper .swiper-button-prev svg {
  width: 1.5rem;
}
.maybeYdkSwiper .swiper-button-next path,
.maybeYdkSwiper .swiper-button-prev path {
  transition: all 300ms;
}
.maybeYdkSwiper .swiper-button-next:hover,
.maybeYdkSwiper .swiper-button-prev:hover {
  background: #262626;
}
.maybeYdkSwiper .swiper-button-next:hover svg path,
.maybeYdkSwiper .swiper-button-prev:hover svg path {
  stroke: #fff;
}
.maybeYdkSwiper .swiper-pagination {
  color: #fff;
  font-family: "Trip Sans";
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

/* faq */
.faq {
  display: flex;
  margin-top: 6.25rem;
  position: relative;
}
.faq-main-picture {
  width: 29.5rem;
  position: absolute;
  top: 0;
  left: 0;
}

.faq .section-title {
  margin-bottom: 1.5rem;
}
.faq-list {
  display: flex;
  justify-content: space-between;
}

.faq-list-left,
.faq-list-right {
  width: 28.125rem;
}

.faq.box-container .faq-container .faq-item {
  margin-bottom: 2.5rem;
}

.faq-item.faq-item-active .faq-item-visible {
  border-color: #e35c13;
}
.faq-item.faq-item-active .faq-item-visible span {
  color: #e35c13;
}

.faq-item.faq-item-active .faq-item-visible .faq-item-btn svg:nth-child(1) {
  visibility: visible;
  opacity: 1;
}

.faq-item.faq-item-active .faq-item-visible .faq-item-btn svg:nth-child(2) {
  visibility: hidden;
  opacity: 0;
}
.faq.box-container .faq-container {
  margin-left: auto;
}

.faq.box-container .faq-container .faq-item .faq-item-visible {
  height: fit-content;
  cursor: pointer;
}

.faq.box-container .faq-container .faq-item .content-faq {
  height: 0;
  transition: all 0.5s;
  margin-top: 16px;
}
.faq-list .faq-item .faq-item-visible span {
  height: 3em;
}
.faq.box-container .faq-container .faq-item .content-faq p {
  margin-bottom: 10px;
}

.faq-list-left {
  margin-right: 1.5rem;
}

.faq-item {
  position: relative;
  width: 28.125rem;
  overflow: hidden;
  padding: 0;
  transition: padding 300ms;
}
.faq-item span {
  color: #6a6a6a;
  font-family: "Trip Sans";
  font-size: 1rem;
  font-style: normal;
  font-weight: 700;
  line-height: 150%; /* 1.5rem */
  letter-spacing: 0.0125rem;
}
.faq-item-visible {
  display: flex;
  justify-content: space-between;
  padding-bottom: 0.5rem;
  border-bottom: 1px solid #6a6a6a;
}
.faq-item-btn {
  position: relative;
  width: 1.25rem;
  height: 1.25rem;
}
.faq-item-btn > svg:nth-child(1) {
  position: absolute;
  width: 1.25rem;
  opacity: 0;
  top: 0;
  left: 0;
  visibility: hidden;
}
.faq-item-btn > svg:nth-child(2) {
  position: absolute;
  width: 1.25rem;
  opacity: 1;
  top: 0;
  left: 0;
  visibility: visible;
  cursor: pointer;
}
.faq-item > p {
  color: #454545;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 400;
  line-height: 150%; /* 1.3125rem */
  letter-spacing: 0.00219rem;
  padding-top: 0.5rem;
}
.faq-item.active .faq-item-btn > svg:nth-child(1) {
  opacity: 1;
  visibility: visible;
}
.faq-item.active .faq-item-btn > svg:nth-child(2) {
  opacity: 0;
  visibility: hidden;
}
.faq-item.active h3 {
  color: #e35c13;
}

/* best-vn */
.best-vietname-mb {
  width: 72.5625rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-top: 3.21rem;
  margin-bottom: 6.25rem;
}
.best-vietname-mb h2 {
  color: #1a1a1a;
  text-align: center;
  font-family: "Trip Sans";
  font-size: 2.25rem;
  font-style: normal;
  font-weight: 900;
  line-height: 110%; /* 2.475rem */
  letter-spacing: 0.0225rem;
}
.best-vietname-mb > .best-content {
  display: flex;
  flex-direction: column;
  width: 72.5625rem;
  margin-top: 1.25rem;
  height: 7.875rem;
  overflow: hidden;
  position: relative;
}
.best-vietname-mb > .best-content h2 {
  margin-top: 3rem;
  margin-bottom: 1rem;
}
.best-vietname-mb > .best-content h3 {
  margin-top: 1.5rem;
  margin-bottom: 0.75rem;
}
.best-vietname-mb > .best-content p {
  margin-top: 0.25rem;
}
.best-vietname-mb p {
  color: #454545;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 400;
  line-height: 150%;
  letter-spacing: 0.00219rem;
}
.best-vietname-mb > .best-content::before {
  display: block;
  width: 100%;
  height: 100%;
  visibility: visible;
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  background: linear-gradient(
    180deg,
    rgba(255, 255, 255, 0) 0%,
    rgba(255, 255, 255, 0.98) 97.92%
  );
}
.best-vietname-mb > .best-content.active {
  height: fit-content;
}
.best-vietname-mb > .best-content.active::before {
  visibility: hidden;
}
.best-vietname-mb button {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-top: 1.75rem;
  color: #262626;
  font-family: "Trip Sans";
  font-size: 0.875rem;
  font-style: normal;
  font-weight: 700;
  line-height: 120%; /* 1.05rem */
  letter-spacing: 0.00875rem;
  background: transparent;
  border: 0px;
  cursor: pointer;
}
.best-vietname-mb button:nth-child(4) {
  display: none;
}
.best-vietname-mb button svg {
  margin-bottom: -0.25rem;
}

/* tripadvisorreview */
.customer-satisfaction {
  margin-top: 6.25rem;
}
.elfsight-app-8f488444-9f35-4dc1-ba18-21347a1d6f44 {
  margin-top: 2rem;
}
.customer-satisfaction-heading {
  display: flex;
  justify-content: space-between;
}
.customer-satisfaction-heading h2 {
  color: #1a1a1a;
  width: 27.5rem;
}
.customer-satisfaction-btn {
  display: flex;
}
.customer-satisfaction-btn > button:nth-child(1) {
  padding: 0 0.88rem;
  height: 3rem;
  color: #fff;
  background: #262626;
  border: 1px solid #a9a9a9;
}
.customer-satisfaction-btn > button:nth-child(2) {
  padding: 0 0.88rem;
  height: 3rem;
  border: 1px solid #a9a9a9;
  border-left: 0px;
  background: #fff;
}
.customer-satisfaction-btn > button:nth-child(2) > img {
  width: auto;
  height: 1.5rem;
}
/* .eapps-widget-toolbar{
    display: none;
} */

/*  */
.about-mte-vid-mobile {
  display: none;
}
.about-mte-description-button-mb {
  display: none;
}
.tour-info-btn-mb {
  display: none;
}
.about-mte-btn-mb {
  display: none;
}
.ourList-title-mb {
  display: none;
}
.tourList-filter-category {
  display: none;
}
.faq-main-picture-mobile {
  display: none;
}
@media only screen and (max-width: 767px) {
  .homepageBannerSwiper .swiper-button-prev,
  .homepageBannerSwiper .swiper-button-next {
    width: 8.96rem;
    height: 8.96rem;
  }
  .homepageBannerSwiper .swiper-button-next svg,
  .homepageBannerSwiper .swiper-button-prev svg {
    width: 4.48rem;
  }
  .top-banner {
    display: none;
  }
  .banner-search-tour {
    width: 100%;
    flex-wrap: wrap;
    bottom: 0;
  }
  .banner-search-tour-input {
    height: 21.6rem;
    background: #fff;
    padding: 4.27rem;
    border: 1px solid #000;
    z-index: 2;
  }
  .banner-search-tour-input:nth-child(1),
  .banner-search-tour-input:nth-child(2) {
    width: 50%;
  }
  .banner-search-tour-input:nth-child(n + 3) {
    width: 100%;
  }
  .banner-button-search-tour {
    width: 100%;
  }
  .banner-search-tour-input-title img {
    height: 5.33333rem;
  }
  .banner-search-tour-input-title span {
    color: #a9a9a9;
    font-size: 3.2rem;
    letter-spacing: 0.016rem;
    margin-left: 2.13rem;
  }
  .banner-search-tour-input-label {
    color: #262626;
    letter-spacing: 0.03733rem;
    font-size: 3.73333rem;
    margin-top: 3.2rem;
  }
  .banner-button-search-tour {
    height: 14.93333rem;
    font-size: 3.73333rem;
    background: #222;
    color: #fff;
  }
  .banner-search-tour-input-choose div {
    padding: 4.27rem;
    font-size: 3.73333rem;
    background: #222;
    color: #fff;
  }
  .why-we-are {
    padding: 16rem 0;
  }
  .why-we-are-item-title {
    font-size: 3.73333rem;
  }
  .why-we-are-list {
    flex-wrap: wrap;
  }
  .why-we-are-item {
    width: 43.73333rem;
  }
  .why-we-are-item-img {
    width: 14.93333rem;
    height: 14.93333rem;
    object-fit: contain;
    margin-top: 5.2rem;
  }
  .why-we-are-item-description {
    font-size: 3.2rem;
    letter-spacing: 0.016rem;
    margin-top: 3.2rem;
  }
  .why-we-are-item-line {
    height: 0.8rem;
    width: 2.93333rem;
    margin-top: 3.2rem;
  }
  .why-we-are-item:nth-child(n + 3) {
    padding-top: 6.4rem;
    margin-top: 6.4rem;
    position: relative;
  }
  .why-we-are-item:nth-child(n + 3)::before {
    content: "";
    width: 125%;
    border: 1px solid #f1f1f1;
    position: absolute;
    top: 0;
    left: 0;
  }
  .why-we-are {
    overflow: hidden;
  }
  .why-we-are button {
    display: none;
  }

  /*  */
  .about-mte-expert > div:nth-child(1) {
    flex-direction: column;
  }
  .about-mte-left {
    width: 100%;
  }
  .about-mte-title {
    width: 100%;
  }
  .about-mte-vid {
    display: none;
  }
  .about-mte-right {
    width: 100%;
  }
  .about-mte-vid-mobile {
    display: block;
    width: 91.46667rem;
    height: 51.3656rem;
    margin-top: 10.02rem;
  }
  .about-mte-vid-mobile iframe {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .about-mte-description {
    margin-top: 0;
    background: #262626;
    height: 65rem;
    margin-bottom: -100rem;
  }
  .about-mte-description-wrapper {
    flex-direction: column;
    width: 100%;
    padding: 4.27rem;
  }
  .about-mte-description-item p {
    font-size: 3.73333rem;
  }
  .about-mte-description {
    width: 100%;
    backdrop-filter: unset;
    position: relative;
    margin-bottom: -100rem;
  }
  .about-mte-description-item {
    width: 100%;
  }
  .about-mte-description-item:not(:first-child) p {
    background: linear-gradient(
      180deg,
      #f1f1f1 0%,
      rgba(241, 241, 241, 0) 41.41%
    );
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .about-mte-description-item {
    flex-direction: column;
  }
  .about-mte-description-item svg {
    width: 5rem;
    transform: rotate(90deg);
    margin-top: 3rem;
  }
  .about-mte-description-item:not(:first-child) {
    margin-top: 3.5rem;
  }
  .about-mte-description-button-mb {
    display: block;
    position: absolute;
    bottom: 5.33rem;
    width: 6.4rem;
    left: 50%;
    transform: translateX(-50%);
  }
  .about-mte {
    margin-bottom: 64rem;
  }
  .aboutTextInfinite .swiper-slide {
    color: #c5c5c5;
    font-size: 9.86667rem;
  }
  .most-popular-tour {
    margin-top: 16rem;
  }
  .popularTours .swiper-slide {
    flex-direction: column;
    border: 1px solid #c5c5c5;
  }
  .popularTours .main-picture {
    width: 100%;
    height: 65.9144rem;
  }
  .popularTours .tour-info {
    width: 100%;
  }
  .tour-info {
    display: flex;
    flex-direction: column;
  }
  .tour-info-title {
    font-size: 4.26667rem;
    padding-bottom: 2.67rem;
    width: 85.33333rem;
    margin: 0 auto;
    margin-top: 2.67rem;
  }
  .tour-info-price {
    font-size: 3.73333rem;
    letter-spacing: 0.03733rem;
    font-weight: 400;
    width: 85.33333rem;
    margin: 0 auto;
    margin-top: 2.13rem;
    padding-bottom: 2.67rem;
  }
  .tour-info-price span {
    font-size: 5.33333rem;
    margin-left: 1.25rem;
    font-weight: 800;
  }
  .tour-info-detail-item > img {
    height: 4.26667rem;
    margin-right: 1.07rem;
  }
  .tour-info-detail-item > span {
    font-size: 3.73333rem;
    letter-spacing: 0.03733rem;
  }
  .popularTours .swiper-button-next,
  .popularTours .swiper-button-prev {
    width: 8.53333rem;
    height: 8.53333rem;
    top: 30%;
  }
  .popularTours .swiper-button-next svg,
  .popularTours .swiper-button-prev svg {
    width: 4.26667rem;
  }
  .tour-info-detail > .tour-info-detail-item:not(:first-child) {
    margin-top: 2.27rem;
  }
  .tour-info-thumbs {
    display: none;
  }
  .tour-info-detail {
    width: 85.33333rem;
    margin: 0 auto;
    margin-top: 2.67rem;
    border-bottom: 0px;
    display: flex;
    flex-direction: column;
  }
  .tour-info-detail .tour-info-detail-item:nth-child(2) {
    order: 1;
  }

  .tour-info-description p {
    display: none;
  }
  .tour-btn-primary {
    background: #e35c13;
    color: #fff;
    width: 39.4333rem;
    height: 12.8rem;
  }
  .tour-btn-secondary {
    display: none;
  }
  .tour-info-btn {
    margin-top: 4.8rem;
  }
  .popularTours .tour-info {
    padding: 0;
  }
  .ppTour-tripad-logo {
    display: none;
  }
  .ppTours {
    margin-top: 5.33rem;
  }
  .tour-info-detail-item button {
    display: none;
  }
  .tour-info-btn-mb {
    display: block;
    flex-grow: 1;
    background: #fff;
    border: 0px;
  }
  .popularTours {
    padding-bottom: 7.5rem;
  }
  .popularTours .swiper-pagination .swiper-pagination-bullet {
    width: 2.13333rem;
    height: 2.13333rem;
  }
  .tourList-category {
    flex-direction: column;
    width: 100%;
    padding-left: 0;
  }
  .tourList-category-left {
    width: 91.66667rem;
    margin: 0 auto;
  }
  .tourList-category-left-container .arrow-down {
    display: none;
  }
  .tourList-category-short-description {
    width: 100%;
  }
  .tourList-category-short-description > div p {
    font-size: 3.2rem;
    letter-spacing: 0.016rem;
  }
  .tourList-category-short-description-item img {
    width: 4.26667rem;
  }
  .tourList-category-short-description-item span {
    font-size: 3.2rem;
    letter-spacing: 0.016rem;
  }
  .tourList-category-short-description .year,
  .tourList-category-short-description .percent {
    font-size: 3.2rem;
    letter-spacing: 0.016rem;
    margin-left: 2.4rem;
  }
  .tourList-category-short-description > div {
    display: flex;
    flex-wrap: wrap;
    padding: 2.13rem;
  }
  .tourList-category-short-description > div > div:nth-child(2) {
    width: 55%;
  }
  .tourList-category-short-description > div > div:nth-child(3) {
    flex-grow: 1;
    padding-left: 2.13rem;
    border-left: 1px solid rgba(197, 197, 197, 0.4);
  }
  .tourList-category-short-description button {
    height: 11.73333rem;
  }
  .tourList-category-short-description > div > div {
    padding-top: 2.13rem;
    justify-content: flex-start;
  }
  .tourListSwiper {
    margin-top: 4.27rem;
    margin-left: 0;
    padding-left: 4.27rem;
    padding-right: 0;
  }
  .tourListSwiper {
    width: 100%;
  }
  .tourList-slide-info-img {
    height: 57.86667rem;
  }
  .tour-item-price {
    font-size: 4.26667rem;
    letter-spacing: 0.05333rem;
    width: 74.1333rem;
    padding-bottom: 2.67rem;
    margin-top: 2.13rem;
  }
  .tour-item-price span {
    font-size: 4.26667rem;
    letter-spacing: 0.05333rem;
    margin-left: 1.25rem;
  }
  .tourList-slide-info .tour-item-title {
    font-size: 4.26667rem;
    letter-spacing: 0.05333rem;
    letter-spacing: 0.05333rem;
    padding: 0;
    width: 74.1333rem;
    margin: 0 auto;
    margin-top: 2.6rem;
  }
  .tour-info-list {
    width: 74.1333rem;
    padding: 2.67rem 0 4.8rem 0;
    display: flex;
    flex-direction: column;
  }

  .tour-info-detail-item > span:nth-child(3) {
/*     margin-left: 2.13rem; */
  }
  .tourList-category-short-description > div > div:nth-child(2) {
    margin-bottom: 0;
  }
  .tour-item-btn {
    height: 12.8rem;
  }
  .tour-item-btn > button {
    width: 85%;
    background: #e35c13;
  }
  .tour-item-btn > button a {
    color: #fff;
  }
  .tour-item-btn > div svg {
    width: 4.6rem;
  }
  .customize-your-tour {
    position: relative;
    padding: 5.33rem 4.27rem 10rem 4.27rem;
    overflow: hidden;
  }
  .customize-your-tour .box-container {
    position: relative;
    z-index: 4;
  }
  .customize-your-tour .box-container {
    justify-content: center;
    flex-direction: column;
  }
  .customize-your-tour-text {
    font-size: 6.4rem;
  }
  .customize-your-tour-text h2 {
    width: 100%;
    padding: 0 20rem;
    text-align: center;
  }
  .customize-your-tour-text p {
    width: 100%;
    font-size: 3.73333rem;
    text-align: center;
    margin-top: 4.27rem;
  }
  .customize-your-tour button {
    width: 46.13333rem;
    height: 46.13333rem;
    background: transparent;
    backdrop-filter: blur(3px);
    margin-top: 38rem;
    position: relative;
    z-index: 5;
  }
  .tourList-category-short-description > div > div:nth-child(3) > span {
    font-size: 3.2rem;
    margin-left: 1.2rem;
  }
  .customize-your-tour button span {
    font-size: 5.33333rem;
    color: #fff;
    position: relative;
    z-index: 5;
  }
  .customize-your-tour button::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 105%;
    height: 105%;
    background: linear-gradient(
      180deg,
      rgba(255, 255, 255, 1) 0%,
      rgba(0, 0, 0, 0) 100%
    );
    border-radius: 50%;
  }
  .customize-your-tour button::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 89, 0, 0.8);
    border-radius: 50%;
  }
  .customize-your-tour-text {
    display: flex;
    flex-direction: column;
  }
  .customize-your-tour-text img {
    order: 3;
    transform: rotate(90deg);
    height: 0.75rem;
    margin-left: 10rem;
	width: 80%;
  }
  .customize-your-tour-overlay {
    background: linear-gradient(
      180deg,
      #010101 0%,
      rgba(12, 12, 12, 0.54) 50.02%
    );
  }
  .customize-your-tour-img-absolute {
    width: 140%;
    left: 50%;
    transform: translateX(-45%);
  }
  .available-join {
    width: 100%;
    margin-top: 16rem;
  }
  .available-join > p {
    font-size: 3.73333rem;
    letter-spacing: 0.00933rem;
    margin-top: 3.2rem;
    padding: 0 2.67rem;
  }
  .available-join-time {
    width: 100%;
  }
  .available-join-time-heading span {
    font-size: 5.33333rem;
    font-weight: 800;
  }
  .available-join-time-heading {
    justify-content: center;
    margin-top: 6.4rem;
  }
  .available-join-time-heading > span:not(:first-child) {
    margin-left: 3.27rem;
  }
  .available-join-time-heading svg {
    width: 4.26667rem;
    margin-left: 1.07rem;
  }
  .available-join-time-item {
    width: 16rem;
    height: 16rem;
    flex-shrink: 0;
  }
  .available-join-time-item-wrapper {
    width: 15.5rem;
    height: 15.5rem;
  }
  .available-join-time-item-wrapper > div:nth-child(1) {
    font-size: 3.2728rem;
    letter-spacing: 0.0328rem;
  }
  .available-join-time-item-wrapper svg {
    width: 1.47777rem;
    margin-top: 0.36rem;
  }
  .available-join-time-item-wrapper img {
    height: 4.5rem;
  }
  .available-join-time-list {
    margin-top: 6.4rem;
    padding-left: 4.27rem;
  }
  .tourList-slide-info-date {
    padding: 2.13rem;
  }
  .tourList-slide-info-date svg {
    width: 5.33333rem;
  }
  .tourList-slide-info-date span {
    font-size: 3.73333rem;
    margin-left: 2.13rem;
  }
  .tourToJoinSwiper {
    margin-top: 4.27rem;
  }
  .tourToJoinSwiper .swiper-button-next,
  .tourToJoinSwiper .swiper-button-prev {
    display: none;
  }
  .tourToJoinSwiper .tour-item-btn > button {
    background: #e35c13;
  }
  .tourToJoinSwiper .tour-item-btn > button a {
    color: #fff;
  }
  .available-join > button {
    width: 37.06667rem;
    height: 11.73333rem;
    margin-top: 5.33rem;
  }
  .amazing-destinations {
    margin-top: 16rem;
  }
  .amazing-destinations-input-title {
    font-size: 3.2rem;
    letter-spacing: 0.016rem;
    color: #828282;
  }
  .amazing-destinations-select {
    flex-wrap: wrap;
  }
  .amazing-destinations-select .amazing-destinations-input:nth-child(2) {
    order: 1;
    width: 100%;
    margin-top: 4.27rem;
  }

  .amazing-destinations-select .amazing-destinations-input:nth-child(3) {
    width: 43.6rem;
    margin-top: 0;
    margin-left: 3.27rem;
  }
  .amazing-destinations-input:nth-child(-n + 2) {
    width: 44.13333rem;
  }
  .amazing-destinations-input {
    flex-direction: column;
    align-items: start;
  }
  .amazing-destinations-input-selected {
    width: 100%;
    height: 10.66667rem;
    justify-content: space-between;
    padding: 0 4.27rem;
    margin-left: 0;
    margin-top: 1.6rem;
  }
  .amazing-destinations-input-selected span {
    font-size: 4.26667rem;
    letter-spacing: 0.01067rem;
  }
  .amazing-destinations-input-selected svg {
    width: 4.26667rem;
  }
  .amazing-destinations-input:nth-child(3) {
    margin-top: 4.27rem;
    width: 100%;
  }
  .amazing-destinations-input-title.experience {
    display: none;
  }
  .amazing-destinations-input ul {
    font-size: 3.73333rem;
    padding: 2.67rem;
  }
  .amazing-destinations-input-selected svg {
    position: relative;
    z-index: 4;
  }
  .amazingDestinationSwiper {
    margin-top: 5.33rem;
    height: 102.13333rem;
    padding-bottom: 7.5rem;
  }
  .amazing-destination-item-info p {
    font-size: 4.26667rem;
    letter-spacing: 0.05333rem;
    color: white;
  }

  .amazing-destination-item-info p a {
    color: #fff;
  }
  .amazing-destination-item-info-2 img {
    width: auto;
    height: 4.26667rem;
  }
  .amazing-destination-item-info-2 > div > span {
    font-size: 3.73333rem;
    letter-spacing: 0.03733rem;
    color: #c5c5c5;
    margin-left: 2.13rem;
  }
  .amazing-destination-item-info-2 > div:not(:first-child) {
    margin-left: 9.6rem;
  }
  .amazing-destination-item-info {
    position: static;
    border-bottom: 0px;
  }
  .amazing-destination-item-info-destination {
    right: auto;
    left: 4.27rem;
    bottom: auto;
    top: 6.4rem;
    padding: 1.6rem;
  }
  .available-join-time-list {
    overflow-y: hidden;
    overflow-x: scroll;
  }
  .available-join-time-item:not(:first-child) {
    margin-left: 5.33rem;
  }
  .amazingDestinationSwiper .swiper-slide > div:nth-child(3) {
    position: static;
  }
  .amazing-destination-item-info-destination span {
    font-size: 3.2rem;
    letter-spacing: 0.016rem;
    margin-left: 1.07rem;
  }
  .amazingDestinationSwiper .swiper-slide {
    padding-bottom: 6.4rem;
  }
  .amazing-destination-item-info-2 {
    margin-top: 3.2rem;
  }
  .amazingDestinationSwiper .swiper-slide::before {
    content: "";
    width: 0.26667rem;
    height: 67.13333rem;
    position: absolute;
    top: 6.4rem;
    left: 4.27rem;
    background: rgba(255, 255, 255, 0.4);
    z-index: 3;
  }
  .amazingDestinationSwiper .swiper-button-next,
  .amazingDestinationSwiper .swiper-button-prev {
    display: none;
  }
  .amazing-destinations > button {
    width: 37.06667rem;
    height: 11.73333rem;
    margin-top: 5.333rem;
  }
  .amazingDestinationSwiper .swiper-pagination .swiper-pagination-bullet {
    width: 2.13333rem;
    height: 2.13333rem;
  }
  .tourListSwiper .swiper-button-next,
  .tourListSwiper .swiper-button-prev {
    display: none;
  }
  .about-mte-btn-mb {
    display: flex;
    width: 91.46667rem;
    margin: 0 auto;
  }
  .about-mte-btn-mb > button {
    width: 50%;
    height: 13.06667rem;
  }
  .about-mte-btn-mb > button:nth-child(1) {
    background: #f96515;
    border: 0px;
    color: #fff;
  }
  .about-mte-btn-mb > button:nth-child(2) {
    border: 1px solid #f96515;
    background: #fff;
    color: #f96515;
  }
  .about-mte-btn-mb > button:nth-child(2) svg {
    margin-left: 2.13rem;
  }
  .ourList-title-mb {
    display: block;
  }
  .tourList-filter-category {
    display: block;
    margin-top: 5.33rem;
  }
  .tourList-filter-category-wrapper {
    display: flex;
    justify-content: space-between;
  }
  .tourList-filter-category-item {
    width: 28.35555rem;
    height: 9.06667rem;
    color: #1d1d1d;
    background: #fff;
    border: 1px solid #1a1a1a;
    transition: all 300ms;
  }
  .tourList-filter-category-item.active {
    background: #222;
    color: #fff;
  }
  .tourList-category {
    display: none;
  }
  .tourList-category.active {
    display: block;
  }
  .tourList-category-title {
    display: none;
  }
  .tourToJoinSwiper {
    width: 100%;
    padding-left: 4.27rem;
    padding-right: 0;
  }
  /* .available-join-time-list-wrapper{
        flex-wrap: wrap;
    } */
}

/*  */
:root {
  --width-mobile: 767px;
}
.tab-menu {
  display: none;
}
.menu-trigger {
  display: none;
}

@media screen and (max-width: 767px) {
  .menu-trigger {
    display: block;
    width: 9.33333rem;
  }
  .ourMotobikeSwiper {
    width: 100%;
    padding-left: 4.27rem;
  }
  .tourGuideSwiper {
    width: 100%;
    padding-left: 4.27rem;
  }
  /* RESPONSIVE FOOTER */
  .footer-info-title {
    font-size: 3.2rem;
    margin-bottom: 1.8rem;
  }
  .footer-sec1-left {
    width: 100%;
  }
  .footer-sec1 #inforFooterDropdown {
    /* height: 0; */
    /* overflow: hidden; */
    /* transition: all 300ms; */
    position: relative;
    padding-bottom: 0;
    overflow: hidden;
    transition: all 300ms;
  }

  .footer-sec1-left #inforFooterDropdown ul {
    flex-direction: row !important;
    flex-wrap: wrap;
    color: var(--greyscaletext-5, #f1f1f1);
    font-size: 3.73333rem;
    font-style: normal;
    font-weight: 700;
    letter-spacing: 0.03733rem;
    position: absolute;
    left: 0;
    width: 100%;
  }
  #labelTourDropdownFooter {
    position: relative;
    overflow: hidden;
    padding-bottom: 0;
    transition: all 300ms;
  }
  #labelTourDropdownFooter #dropdownTourFooter {
    position: absolute;
    left: 0;
    width: 100%;
  }
  .footer-sec1-left .footer-info-ul li {
    font-size: 3.73333rem;
    font-style: normal;
    font-weight: 700;
    letter-spacing: 0.03733rem;
    width: 50%;
    margin-bottom: 5.33rem;
  }
  .footer-info-ul {
    flex-direction: column;
    font-size: 3.73333rem;
    padding-top: 4.27rem;
  }
  .footer-sec1 .footer-sec1-right {
    display: none;
  }
  .footer-sec1 .footer-row-title,
  .footer-sec2 .footer-row-title {
    display: flex;
    justify-content: space-between;
  }
  .footer-sec1 .footer-row-title svg,
  .footer-sec2 .footer-row-title svg {
    display: block;
  }
  .footer-sec2 .footer-info-ul li {
    max-width: 100%;
    margin-bottom: 5.33rem;
    font-size: 3.73333rem;
    font-style: normal;
    font-weight: 700;
    letter-spacing: 0.03733rem;
  }
  .footer-sec3 h2 {
    font-size: 7.3rem;
  }
  .footer-sec4 {
    border: none;
    flex-direction: column;
  }
  .footer-sec4 .footer-sec4-left {
    width: 100%;
    flex-wrap: wrap;
    justify-content: space-between;
  }
  .footer-social-icon {
    height: 10.66667rem;
    width: 10.66667rem;
    margin-right: 3.2rem;
  }
  .footer-social-icon svg {
    height: 9rem;
    width: auto;
    padding: 1.06667rem 2.93333rem;
  }
  .footer-sec4-left > div {
    width: 43.73333rem;
    margin-bottom: 5.3rem;
    align-items: center;
  }
  .footer-social-text span {
    font-size: 3.2rem;
  }
  .footer-social-text h3 {
    font-size: 4.26667rem;
    font-weight: 800;
    font-style: normal;
    line-height: 120%; /* 5.12rem */
    letter-spacing: 0.05333rem;
  }
  .footer-sec4 .footer-contact {
    display: block;
    margin-top: 8rem;
  }
  .footer-sec4 .footer-contact .footer-title-address {
    display: flex;
    justify-content: space-between;
  }
  .footer-sec4 .copyright-mobile {
    display: block;
    color: var(--greyscaletext-5, #f1f1f1);
    font-family: Trip Sans;
    font-size: 3.2rem;
    font-style: normal;
    font-weight: 400;
    line-height: 120%;
    letter-spacing: 0.016rem;
    margin-bottom: 6.4rem;
  }
  .footer-sec4-right {
    margin-bottom: 5rem;
  }
  .footer-sec4-right img {
    height: 42rem;
  }
  .footer-contact > div {
    margin-bottom: 6.4rem;
  }
  footer .copyright {
    display: none;
  }
  /* END FOOTER */

  /* BEST-VIETNAM */
  .faq-main-picture {
    display: none;
  }
  .faq-main-picture-mobile {
    display: block;
    width: 37.34133rem;
    height: 36.51653rem;
    flex-shrink: 0;
    transform: scaleX(-1);
  }
  .best-vietname-mb {
    width: 100%;
    padding: 0 5.46667rem;
  }
  .best-vietname-mb div {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
  }
  .best-vietname-mb .section-title {
    display: none;
  }
  .best-vietname-mb .section-title-mobile {
    display: block;
    color: #1a1a1a;
    text-align: start;
    font-size: 6.4rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%;
    letter-spacing: 0.0225rem;
  }
  .best-vietname-mb button {
    font-size: 3.73333rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%;
    letter-spacing: 0.03733rem;
  }
  .best-vietname-mb > .best-content {
    width: 100%;
    margin-top: 1.25rem;
    height: 41.06667rem;
    overflow: hidden;
    position: relative;
  }
  .best-vietname-mb p {
    font-size: 3.73333rem;
    font-style: normal;
    letter-spacing: 0.00219rem;
  }
  /* END BEST-VIETNAM */

  /* FAQ */
  .faq-container {
    width: 100%;
  }
  .faq-item-btn {
    width: 5.33333rem;
    height: 5.33333rem;
  }
  .faq-item-btn > svg:nth-child(1),
  .faq-item-btn > svg:nth-child(2) {
    width: 5.33333rem;
  }

  .faq-list {
    flex-direction: column;
    width: 100%;
  }
  .faq-list .faq-item {
    width: 100%;
  }
  .faq-item span {
    font-size: 4.26667rem;
    font-style: normal;
    font-weight: 800;
    line-height: 150%;
    letter-spacing: 0.05333rem;
  }
  .faq-item > p {
    font-size: 3.73333rem;
    font-style: normal;
    font-weight: 400;
    line-height: 150%;
    letter-spacing: 0.00933rem;
    padding-top: 0.5rem;
  }
  /* .section-title {
        color: var(--grey-grey-900, #1A1A1A);
        font-family: Trip Sans;
        font-size: 6.4rem;
        font-style: normal;
        font-weight: 700;
        line-height: 120%; 
        margin-bottom: 1rem;
        margin-top: 6rem;
    } */
  .faq-item-visible {
    padding-bottom: 2.13rem;
  }
  /* END FAQ */

  /* TOURT GUIDE */
  .tour-guide-header {
    flex-direction: column;
  }
  .tour-guide-header p.section-title {
    width: 100%;
    font-size: 6.4rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%;
  }
  .tour-guide-header p:not(.section-title) {
    font-size: 3.73333rem;
    font-weight: 400;
    line-height: 150%; /* 5.6rem */
    letter-spacing: 0.00933rem;
    padding-right: 0;
    margin-top: 4rem;
  }
  .tour-guide-header button {
    display: none;
  }
  .tour-guide-picture {
    height: 70rem;
    position: relative;
  }
  .tour-guide-name {
    margin-bottom: 1.34rem;
    margin-top: 2.13rem;
    font-size: 4.26667rem;
    font-weight: 800;
    letter-spacing: 0.05333rem;
  }
  .tour-guide-year-experience img {
    width: 7.46667rem;
  }

  .tour-guide-year-experience > span:nth-child(2) {
    font-size: 3.73333rem;
    font-style: normal;
    font-weight: 400;
    line-height: 120%; /* 4.48rem */
    letter-spacing: 0.03733rem;
  }
  .tour-guide-year-experience > span:nth-child(3) {
    font-size: 3.73333rem;
    font-weight: 800;
    line-height: 120%; /* 4.48rem */
    letter-spacing: 0.03733rem;
  }
  .tourGuideSwiper .swiper-button-next,
  .tourGuideSwiper .swiper-button-prev {
    display: none;
  }
  .tour-guide-year-experience {
    padding: 1.86rem;
  }
  /* END TOUR GUIDE */

  /* OUR MOTIBIKE */
  .our-motobikes-header {
    flex-direction: column;
  }
  .our-motobikes-header h2:nth-child(1) {
    font-size: 5.33333rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%;
  }
  .our-motorbikes-title2 {
    display: none;
  }
  .our-motorbikes-title2-mobile {
    display: block;
    color: var(--greyscaletext-40, #6a6a6a) !important;
    font-family: Trip Sans;
    font-size: 4.26667rem;
    font-style: normal;
    font-weight: 500;
    line-height: 120%;
    letter-spacing: 0.05333rem;
    margin-bottom: 5rem;
  }
  .our-motobikes-header button {
    display: none;
  }
  .our-motorbikes-arrow1 {
    display: none;
  }
  .ourMotobikeSwiper .swiper-slide {
    flex-direction: column;
  }
  .our-motobike-slide-title {
    flex-direction: column;
    border-right: 1px solid #262626;
    border-bottom: none;
    width: 11.46667rem;
    height: 51.46667rem;
  }
  .our-motobike-slide-title h3 {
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
    border-bottom: 1px solid #1a1a1a;
  }
  .our-motobike-slide-left {
    width: 100%;
    display: flex;
  }
  .our-motobike-slide-picture {
    width: 100%;
    height: 51.46667rem;
  }
  .our-motobike-slide-right {
    width: 100%;
    border-top: 1px solid #262626;
    border-left: none;
  }
  .our-motobike-slide-right ul {
    font-size: 3.2rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%; /* 3.84rem */
    letter-spacing: 0.016rem;
    padding: 3.2rem;
  }
  .our-motobike-slide-right ul li {
    padding-left: 6.4rem;
  }
  .our-motobike-slide-right ul li::before {
    width: 4.26667rem;
    height: 4.26667rem;
  }
  .our-motobike-slide-right ul li:not(:first-child) {
    margin-top: 2.13rem;
  }
  .contact-btn-mobile {
    font-size: 3.73333rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%;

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
  .booknow-btn {
    border: 1px solid var(--greyscaletext-80, #262626);
    background: var(--orange-orange-600, #e35c13);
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
  .our-motobikes .swiper-button-prev,
  .our-motobikes .swiper-button-next {
    display: none !important;
  }

  /* END OUR MOTOBIKE */

  /* MAYBE YDK */
  .maybe-ydk {
    margin: 6.25rem 0;
    width: 100%;
  }
  .maybe-ydk-list {
    display: block;
  }
  .maybe-ydk-list .maybeYdkSwiper {
    height: 71.73333rem !important;
  }
  .maybe-ydk-heading button {
    display: none;
  }
  .maybe-ydk-heading p {
    width: 100%;
    text-align: center;
    font-family: Trip Sans;
    font-size: 6.4rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%;
  }
  .maybe-ydk-item {
    display: none;
  }
  .maybeYdkSwiper .swiper-slide,
  .maybe-ydk-item {
    padding: 1.5rem 6.5rem;
  }
  .maybeYdkSwiper .maybeYdk-category {
    height: 40.22919rem;
    position: relative;
    z-index: 3;
  }
  .maybeYdkSwiper .swiper-button-next {
    top: 56%;
    right: 4%;
    transform: translateY(-56%);
  }
  .maybeYdkSwiper .swiper-button-prev {
    top: 56%;
    left: 4%;
    transform: translateY(-56%);
  }
  .maybeYdkSwiper .swiper-pagination {
    display: none;
  }
  .maybeYdkSwiper .swiper-button-next,
  .maybeYdkSwiper .swiper-button-prev {
    width: 8.53333rem;
    height: 8.53333rem;
  }
  .maybeYdkSwiper .swiper-button-next svg,
  .maybeYdkSwiper .swiper-button-prev svg {
    width: 4.5rem;
  }
  .maybeYdk-category > div {
    font-size: 3.2rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%; /* 3.84rem */
    letter-spacing: 0.016rem;
    padding: 1.06667rem 1.6rem;
    backdrop-filter: blur(2px);
    width: fit-content;
  }
  .maybeYdkSwiper .swiper-slide .maybeYdk-title {
    width: 72.125rem;
  }
  .maybeYdkSwiper .swiper-slide .maybeYdk-title,
  .maybe-ydk-item .maybeYdk-title {
    font-size: 3.73333rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%; /* 4.48rem */
    letter-spacing: 0.03733rem;
  }
  .maybe-ydk .button-seeall-mobile {
    display: flex;
    justify-content: center;
    margin-top: 5.33rem;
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
    text-align: center;
    font-family: Trip Sans;
    font-size: 3.73333rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%; /* 4.48rem */
  }
  /* END MAYBE YDK */

  /* TAB MENU */
  .tab-menu {
    display: block !important;
    width: 100vw;
    height: 100vh;
    /* background-color: black; */
    position: fixed;
    top: 0;
    z-index: 99;
    color: white;
    background-image: url("https://motorbiketourexpert.com/wp-content/uploads/2023/12/z4811794970116_ab66f21ce7389d7d822c87cf5d5ff8cf-1.png");
    background-repeat: no-repeat;
    background-size: cover;
    transform: translateX(-100%);
    transition: all 400ms;
  }
  .tab-menu .layout-tab {
    position: relative;
    padding-top: 3.2rem;
  }
  .tab-menu .layout-tab::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: -1;
  }
  .tab-menu .header-logo {
    display: flex;
    justify-content: space-between;
    width: 100%;
    padding: 0 3.2rem;
  }
  .tab-menu .header-logo img {
    width: 13.33333rem;
    height: 10.6896rem;
  }
  .tab-menu .header-logo svg {
    width: 9.33333rem;
    height: 9.33333rem;
  }
  .menu-search {
    display: flex;
    width: 100%;
    margin-top: 7.33rem;
    padding: 0 3.2rem;
    margin-bottom: 5.33rem;
  }
  .menu-search input {
    background: none;
    color: white;
    border: 1px solid var(--greyscaletext-5, #f1f1f1);
    flex: 1;
    border-radius: 0;
    padding-left: 3.73rem;
  }
  .menu-search input::placeholder,
  .menu-search input {
    color: var(--greyscaletext-5, #f1f1f1);
    font-family: Trip Sans;
    font-size: 3.73333rem;
    font-style: normal;
    font-weight: 400;
    line-height: 120%; /* 4.48rem */
    letter-spacing: 0.03733rem;
  }
  .menu-search .icon-search {
    background: #fff;
    display: flex;
    width: 13.86667rem;
    height: 13.86667rem;
    padding: 1.33333rem;
    justify-content: space-between;
    align-items: center;
    justify-content: center;
  }
  .tab-menu .item-tab-menu {
    border: 1px solid #fff;
    height: 12.8rem;
    width: 100%;
    background-repeat: no-repeat;
    background-size: cover;
  }
  .tab-menu .item-tab-menu:nth-child(1) {
    background-image: url("https://motorbiketourexpert.com/wp-content/uploads/2023/12/1.png");
  }
  .tab-menu .item-tab-menu:nth-child(2) {
    background-image: url("https://motorbiketourexpert.com/wp-content/uploads/2023/12/2.png");
  }
  .tab-menu .item-tab-menu:nth-child(3) {
    background-image: url("https://motorbiketourexpert.com/wp-content/uploads/2023/12/3.png");
  }
  .tab-menu .item-tab-menu:nth-child(4) {
    background-image: url("https://motorbiketourexpert.com/wp-content/uploads/2023/12/4.png");
  }
  .tab-menu .item-tab-menu:nth-child(5) {
    background-image: url("https://motorbiketourexpert.com/wp-content/uploads/2023/12/5.png");
  }
  .tab-menu .item-tab-menu:nth-child(6) {
    background-image: url("https://motorbiketourexpert.com/wp-content/uploads/2023/12/6.png");
  }
  .tab-menu .item-tab-menu:nth-child(7) {
    background-image: url("https://motorbiketourexpert.com/wp-content/uploads/2023/12/7.png");
  }
  .tab-menu .item-tab-menu:nth-child(8) {
    background-image: url("https://motorbiketourexpert.com/wp-content/uploads/2023/12/8.png");
  }
  .tab-menu .item-tab-menu:nth-child(8) {
    background-image: url("https://motorbiketourexpert.com/wp-content/uploads/2023/12/9.png");
  }

  .tab-menu .item-tab-menu .item-text {
    position: relative;
    height: 100%;
    z-index: 10;
    background: linear-gradient(
      90deg,
      rgba(243, 85, 0, 0.95) 32.21%,
      rgba(255, 255, 255, 0) 100%
    );
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-left: 4.27rem;

    color: var(--greyscaletext-0, #fff);
    font-family: Trip Sans;
    font-size: 5.33333rem;
    font-style: normal;
    font-weight: 900;
    line-height: 120%; /* 6.4rem */
    letter-spacing: 0.21333rem;
  }
  .tab-menu .item-tab-menu:not(:first-child) {
    margin-top: 3.2rem;
  }
  .list-content-menu {
    height: calc(100vh - 7.33rem - 14rem - 18.3rem);
    overflow-y: auto;
    padding: 0 3.2rem;
  }
  .tab-menu .contact-menu {
    margin-top: 12.8rem;
  }
  .tab-menu .contact-menu .item-contact:not(:first-child) {
    margin-top: 6.4rem;
  }
  .tab-menu .item-contact .title-address {
    display: flex;
    justify-content: space-between;
    border-bottom: 1px solid rgba(255, 255, 255, 0.5);
    padding-bottom: 2.3rem;
  }
  .tab-menu .item-contact .title-address h4 {
    color: var(--greyscaletext-20, #a9a9a9);
    font-family: Trip Sans;
    font-size: 3.2rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%; /* 3.84rem */
    letter-spacing: 0.016rem;
  }
  .tab-menu .item-contact h2 {
    color: var(--greyscaletext-5, #f1f1f1);
    font-family: Trip Sans;
    font-size: 3.73333rem;
    font-style: normal;
    font-weight: 800;
    line-height: 120%; /* 4.48rem */
    letter-spacing: 0.03733rem;
    margin-top: 2.13rem;
  }
  .menu-social-contact {
    display: flex;
    margin-top: 6.4rem;
    margin-bottom: 15rem;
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
    margin-right: 5.33rem;
  }
  /* END TAB MENU */

  footer {
    padding-bottom: 14rem;
  }

  /* BOTTOM TAB */
  .bottom-tab {
    display: flex !important;
    background-color: #fff;
    /* display: flex; */
    position: fixed;
    bottom: 0;
    z-index: 99;
    width: 100vw;
    border-top: 2px solid black;
  }
  .bottom-tab > div {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 3.23rem;
  }

  .bottom-tab > div p {
    color: var(--gray-scale-50, #727272);
    text-align: center;
    font-family: Trip Sans;
    font-size: 2.4rem;
    font-style: normal;
    font-weight: 900;
    line-height: 4.26667rem; /* 177.778% */
    letter-spacing: 0.13333rem;
  }

  .bottom-tab > div svg {
    width: 3.73333rem;
    height: 3.73333rem;
  }

  .bottom-tab > :first-child {
    background-color: #e35c13;
  }
  .bottom-tab > :first-child p {
    color: #fff;
  }
  /* END BOTTOM TAB */
}
.airport-pickup {
  position: relative;
  margin-top: 5rem;
}

.airport-pickup img {
  position: absolute;
  right: 0;
  z-index: 2;
  transform: translateY(-30%);
  width: 20rem;
}

.airport-pickup .box-marquee-slide {
  background: black;
  font-family: Helvetica Neue, Helvetica, Arial, sans-serif;
  font-size: 14px;
  color: white;
  margin: 0;
  padding: 0;
}

.airport-pickup .marqueeslide {
  width: 100%;
  height: 6.25rem;
}

.airport-pickup .marqueeslide-item {
  text-align: center;
  font-size: 3rem;
  background: black;
  display: flex;
  justify-content: center;
  align-items: center;
  font-family: Trip Sans;
  font-style: normal;
  font-weight: 900;
  line-height: 110%; /* 3.3rem */
  letter-spacing: 0.03rem;
  flex-shrink: 0;
  white-space: no-wrap;
}

.airport-pickup .marqueeslide-item img {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.airport-pickup .swiper-wrapper {
  transition-timing-function: linear;
}
@media only screen and (max-width: 767px) {
  .airport-pickup {
    display: none;
  }
  .tourToJoinSwiper:before,
  .tourToJoinSwiper:after,
  .tourGuideSwiper:before,
  .tourGuideSwiper:after,
  .ourMotobikeSwiper::before,
  .ourMotobikeSwiper:after,
  .tourListSwiper:before,
  .tourListSwiper:after {
    display: none;
  }

  .tourList-title-mb {
    display: flex;
  }

  .tourList-swiper-info {
    display: none;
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
    background: rgba(0, 0, 0, 0.3);
    padding: 3.2rem 4.27rem;
  }

  .tourList-slide-info-img-hover-mb-con {
    width: 100%;
    height: 100%;
    overflow-y: auto;
  }
  .tourList-slide-info-img-hover-mb .tourList-slide-info-img-hover-mb-sub-con {
    width: 100%;
    height: fit-content;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
    padding: 4.27rem;
    min-height: 100%;
  }

  .tourList-slide-info-img-hover-mb .info-img-hover-bg,
  .tourList-slide-info-img-hover-mb .info-img-hover-header,
  .tourList-slide-info-img-hover-mb .info-img-hover-header + img,
  .tourList-slide-info-img-hover-mb .info-img-hover-sub {
    display: none;
  }

  .info-img-hover-main {
    flex-direction: column;
  }

  .info-img-hover-main .info-img-hover-main-highlight,
  .info-img-hover-main .info-img-hover-main-destination {
    width: 100%;
    padding-right: 0;
    color: #262626;
  }

  .info-img-hover-main .info-img-hover-main-highlight div,
  .info-img-hover-main .info-img-hover-main-destination div {
    font-size: 3.2rem;
    font-weight: 700;
    letter-spacing: 0.016rem;
    color: inherit;
    border-bottom: 1px solid black;
    padding-bottom: 2.67rem;
    margin-bottom: 2.67rem;
  }

  .info-img-hover-main .info-img-hover-main-highlight img,
  .info-img-hover-main .info-img-hover-main-destination img {
    display: none;
  }

  .info-img-hover-main .info-img-hover-main-highlight span,
  .info-img-hover-main .info-img-hover-main-destination ol li {
    font-size: 3.73333rem;
    font-weight: 400;
    line-height: 150%;
    letter-spacing: 0.00933rem;
    color: inherit;
    margin-bottom: 2.13rem;
  }

  .info-img-hover-main .info-img-hover-main-destination ol {
    max-height: 70rem;
    padding-left: 4.27rem;
  }

  .info-img-hover-main .info-img-hover-main-highlight {
    margin-bottom: 4.27rem;
  }

  .tour-guide-picture .tour-guide-popup {
    width: calc(100% - 7rem);
    height: calc(100% - 7rem);
    top: 3.5rem;
    left: 3.5rem;
    padding: 3.2rem;
    overflow-y: auto;
  }
  .tour-guide-picture .tour-guide-popup .tour-guide-popup-header {
    padding-bottom: 2.13rem;
    margin-bottom: 2.13rem;
  }

  .tour-guide-picture .tour-guide-popup .tour-guide-popup-header,
  .tour-guide-picture .tour-guide-popup p {
    font-size: 3.73333rem;
    letter-spacing: 0.00933rem;
  }

  .tourList-category-short-description a {
    height: 11.73333rem;
  }

  .tour-info-detail-item {
    margin-bottom: 2.13rem;
  }
  .customer-satisfaction-heading {
    padding: 20rem 0 5.6rem;
  }
  .customer-satisfaction-heading .section-title {
    color: #fff;
    text-align: center;
  }

  .airport-pickup .marqueeslide-item {
    font-size: 4.496rem;
  }

  .airport-pickup .marqueeslide {
    height: 10.93333rem;
  }

  .airport-pickup img {
    width: 33.6rem;
    height: 25.06667rem;
  }

  .bottom-tab a {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    width: 20rem;
    padding: 3.2rem;
  }

  .bottom-tab a p {
    font-size: 2.13333rem;
    font-weight: 900;
    line-height: 4.26667rem;
    letter-spacing: 0.13333rem;
  }

  .bottom-tab a svg {
    width: 4.8rem;
    height: 4.8rem;
  }
  .about-mte-description-item-p {
    -webkit-text-fill-color: #f1f1f1 !important;
    background: none !important;
  }
  .hover-most-popular .list-detail-most-popular {
    display: flex;
    flex-direction: column;
    padding: 0;
  }

  .hover-most-popular ol.list-detail-most-popular {
    padding-left: 5rem;
  }

  .hover-most-popular ol.list-detail-most-popular li {
    list-style-type: auto !important;
  }
  .hover-most-popular .title-most-popular {
    text-transform: uppercase;
  }
  .faq-list-left,
  .faq-list-right {
    width: 100%;
  }
}

@media (min-width: 768) {
  .tourListSwiper .swiper-slide:hover .tourList-slide-info-img > img {
    transform: scale(1.1);
    backdrop-filter: blur(12px);
  }
  .tourToJoinSwiper .swiper-slide:hover .tourList-slide-info-img > img {
    transform: scale(1.1);
    backdrop-filter: blur(12px);
  }
  .tour-item-btn > div:hover svg path {
    background: #e35c13;
    stroke: #fff;
  }
}

	
	
	.youtube-video-banner{
		width: 100%;
		height: 100%;
	}
	.youtube-video-banner > img{
		position: relative;
	}
	.youtube-video-banner iframe{
		width: 100%;
		height: 100%;
		position: absolute;
		top: 0;
		left: 0;
		bottom: 0;
	}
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
	.tour-info-detail-item>span:nth-child(3), .tour-info-detail-item>span{
		white-space: unset !important;
	}
	.tour-info-detail-item>span:nth-child(3){
		display: flex;
		flex-shrink: 0;
	}
	.info-img-hover-main .info-img-hover-main-highlight div::before, .info-img-hover-main .info-img-hover-main-destination div::before{
		bottom: -0.18rem !important;
	}
	.about-mte-right>span{
		transition: all 0.3s
	}
	.about-mte-right  > span:hover::after, .about-mte-right  > span:hover::before{
    display: flex;
    flex-shrink: 0;
}
	.about-mte-right  > a:nth-child(2){
		top: 7%;
		left: 3%;
	}
	
		
	.about-mte-right  > a{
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
	.about-mte-right  > a:nth-child(3){
		top: 1%;
		left: 7%;
	}
	.about-mte-right  > a:nth-child(4) {
		top: 2%;
		left: 34%;
	}
	.about-mte-right  > a:nth-child(5) {
		top: 17%;
		left: 5%;
	}
	.about-mte-right  > a:nth-child(6) {
		top: 44%;
		left: 48%;
	}
	.about-mte-right  > a:nth-child(7) {
		top: 53%;
		left: 36%;
	}
	.about-mte-right  > a:nth-child(8) {
		top: 66%;
		left: 21%;
	}
	.about-mte-right  > a:nth-child(9) {
		bottom: 11%;
		left: 43%;
	}
	.about-mte-right  > a:nth-child(10) {
		bottom: 8%;
		left: 6%;
	}
	.about-mte-right  > a:nth-child(11) {
		top: 32%;
		left: 35%;
	}
	.about-mte-right > a:hover{
		color: #b1480f !important;
		border: 3px solid #000 !important;
	}
	.about-mte-right > a:nth-child(2)::after, .about-mte-right > a:nth-child(3)::after, .about-mte-right > a:nth-child(5)::after,.about-mte-right  > a:nth-child(7)::after, .about-mte-right > a:nth-child(8)::after, .about-mte-right > a:nth-child(10)::after {
		content: "";
		background: url(https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/Arrow_Left_MD.svg);
		width: 0.75rem;
		height: 0.75rem;
		background-size: cover;
		margin-left: 0.26rem;
		display: none;
	}
	.about-mte-right > a:nth-child(4)::before, .about-mte-right > a:nth-child(6)::before,.about-mte-right  > a:nth-child(9)::before, .about-mte-right > a:nth-child(11)::before{
		content: "";
		rotate: 180deg;
		background: url(https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/Arrow_Left_MD.svg);
		width: 0.75rem;
		height: 0.75rem;
		background-size: cover;
		margin-right: 0.26rem;
		display: none;
	}
	.about-mte-right > a:hover::after, .about-mte-right > a:hover::before {
		display: flex;
		flex-shrink: 0;
	}
	.about-mte-right > span:nth-child(12) {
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
		top: unset !important;
		left: unset !important;
	}
	.about-mte-right > span:nth-child(13) {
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
	.tour-info-title,
	.tour-info-price,
	.tour-info-detail, .tourList .tourList-slide-info-img-hover .info-img-hover-header{
		position: relative;
	}
	.tourList .tourList-slide-info-img-hover .info-img-hover-header{
		padding-bottom: 1rem;
		border-bottom: 1px solid #C5C5C5;
	}
	.tour-info-title:before, .tour-info-price:before, .tour-info-detail:before, .tourList .tourList-slide-info-img-hover .info-img-hover-header:before{
		content: "";
		position: absolute;
		width: 4px;
		height: 4px;
		flex-shrink: 0;
		border-radius: 50%;
		bottom: 0;
		transform: translateY(50%);
		background: #c5c5c5;
	}
	.tour-destination-popup:hover{
		opacity: 1;
    	visibility: visible;
	}
	.tour-destination-popup>p{
		position: relative;
		padding-bottom: 0.75rem;
		margin-bottom: 0.75rem;
		border-bottom: 1px solid #262626;
	}
	.tour-destination-popup>p:before{
		content: "";
		position: absolute;
		width: 4px;
		height: 4px;
		flex-shrink: 0;
		border-radius: 50%;
		bottom: 0;
		transform: translateY(50%);
		background: #262626;
	}
	@media screen and (max-width: 767px){
		.about-mte-right  > a,
		.about-mte-right > span:nth-child(12),
		.about-mte-right > span:nth-child(13){
			font-size: 2.21813rem;
			padding: 0.78rem 2.33rem;
		}
		.about-mte-right > a:nth-child(4)::before, .about-mte-right > a:nth-child(6)::before, .about-mte-right > a:nth-child(9)::before, .about-mte-right > a:nth-child(11)::before,
		.about-mte-right > a:nth-child(2)::after, .about-mte-right > a:nth-child(3)::after, .about-mte-right > a:nth-child(5)::after, .about-mte-right > a:nth-child(7)::after, .about-mte-right > a:nth-child(8)::after, .about-mte-right > a:nth-child(10)::after{
			width: 2.75rem;
			height: 2.75rem;
		}
		.tour-info-detail:before{
			display: none;
		}
	}
/* 	.tour-info-title::before,
	.tour-info-price::before
	{
		position: absolute;
		color: #c5c5c5;
		content: ".";
		font-size: 1.7rem;
		z-index: 1;
		bottom: -14.6%;
		left: -0.1rem;
	}
	.tour-info-detail::before{
		position: absolute;
		color: #c5c5c5;
		content: ".";
		font-size: 2.7rem;
		z-index: 1;
		bottom: -1.4rem;
		left: -0.2rem;
	} */
.hover-most-popular {
    width: calc(100% - 4.27rem * 2);
    height: calc(100% - 10.9rem * 2);
    margin: 4.27rem;
    display: block !important;
    z-index: 11;
    visibility: hidden;
}

.logo-travel-choice-banner {
    bottom: calc(6.94rem + 1.3125rem + 1rem);
}

.tourList-category-left {
    overflow: hidden;
}

.overlay-blog {
    position: absolute;
    top: 0;
    bottom: 0;
    height: 100%;
    width: 100%;
    left: 0;
    z-index: 10;
}

.our-motorbikes-title2 {
    position: relative;
    top: 0.2rem;
}

.tour-guide-picture .tour-guide-popup .tour-guide-popup-header::before {
	color: #262626 !important;
}

.tour-guide-year-experience>span:last-child {
    color: #262626;
    font-size: 1.25rem;
    font-weight: 700;
    line-height: 120%;
    letter-spacing: 0.00313rem;
}

.tour-guide-year-experience>span:nth-child(3) {
    margin-top: 0.75rem;
}

.our-motorbikes-arrow1 {
    z-index: 0;
}

.our-motorbikes-arrow2 {
    z-index: 0;
}

.tour-info-thumbs>div {
    flex-shrink: 0;
}

.banner-search-tour-input-choose {
    list-style-type: none;
}

.available-join-time-list-wrapper {
    z-index: 2;
    position: relative;
}

.info-img-hover-main .info-img-hover-main-highlight div::before,
.info-img-hover-main .info-img-hover-main-destination div::before {
    content: ".";
    position: absolute;
    font-size: 1.2rem;
    bottom: -0.23rem;
    left: -0.1rem;
}

.tourList-slide-info .tour-info-detail-item span:nth-child(3) {
    color: #454545 !important;
    font-weight: 400 !important;
}

.tourList-slide-info .tour-item-title {
    overflow: hidden;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
}

/* 	.loader{
		position: absolute;
		display: none;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
	}
	.loader.active{
		display: block;
		background: rgba(255, 255, 255, 0.4);
	} */
.tourToJoinSwiper .swiper-wrapper {
    min-height: 5rem;
    align-items: center;
}

.amazingDestinationSwiper .swiper-wrapper {
    min-height: 5rem;
    align-items: center;
}

.ppTours .swiper-button-next,
.ppTours .swiper-button-prev {
    background: #fff;
    border: 1px solid #000;
}

.ppTours .swiper-button-next svg path,
.ppTours .swiper-button-prev svg path {
    stroke: #000;
}

.ppTours .swiper-button-next:hover,
.ppTours .swiper-button-prev:hover {
    border: none;
}

.tourList .tour-item-btn>button span {
    color: #fff;
}

.tourList-category {
    z-index: 5;
}

.info-img-hover-main .info-img-hover-main-highlight div::before,
.info-img-hover-main .info-img-hover-main-destination div::before {
    bottom: -0.17rem;
}
	.tourGuideSwiper .swiper-wrapper{
		align-items: center;
	}
@media (max-width: 767px) {
	.tourGuideSwiper  .swiper-slide:last-child {
		border: none !important;
		width: 50rem !important;
		align-items: center;
		justify-content: center;
	}
	.tourListSwiper .swiper-slide .tour-info-detail-item > span,
	.tour-info-detail-item>.destinations-content{
		font-weight: 700;
	}
	.tourGuideSwiper .swiper-slide{
		width: 82.4rem !important;
	}
	.tourGuideSwiper .swiper-slide:last-child{
		display: flex;
	}
	.tourGuideSwiper .swiper-slide:last-child>p span {
		width: 40%;
		text-align: center;
	}
	.tourGuideSwiper .swiper-slide:last-child>p{
		width: 28rem;
		height: 28rem;
		border-radius: 50%;
		background: #F96515;
		display: flex;
		justify-content: center;
		align-items: center;
		font-size: 3.7rem;
		color: #fff;
		font-weight: 700;
		line-height: 120%;
		text-transform: uppercase;
		position: relative;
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
		top: 73%;
	}
	.tourList .tour-item-btn>button span{
		display: none;
	}
    .tour-guide-year-experience>span:last-child {
        font-size: 3.73333rem;
    }
	.ppTours .swiper-button-next,
	.ppTours .swiper-button-prev {
		background: unset;
		border: 1px solid #222;
	}
    .banner-search-tour-input-choose {
        font-size: 3.73333rem;
        padding-left: 4.27rem;
        padding-top: 4.27rem;
    }

    #video-banner-pc {
        display: block !important;
        pointer-events: none;
        width: 100vw;
        height: 200rem;
        /* 16:9 aspect ratio - calculate based on browser aspect ratio */
        max-width: 100%;
        max-height: 200rem;
        /* To maintain the 16:9 aspect ratio - calculate based on browser aspect ratio */
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    body .faq.box-container .faq-container .faq-item p {
        font-size: 3.8rem;
    }

    .footer-sec3>span {
        font-size: 7.56rem;
    }

    .tourList-category-short-description .tourList-category-short-description-item {
        display: flex;
        align-items: center;
    }
}

@media (min-width: 768px) {
	.hover-popup-tour>div:first-child>li::before, .hover-popup-about-us>div:nth-child(2)>li::before{
		transition: apacity 0.3s;
		opacity: 0;
	}
	.hover-popup-tour>div:first-child>li:hover::before, .hover-popup-about-us>div:nth-child(2)>li:hover::before{
		display: flex !important;
		flex-shrink: 0;
		opacity: 1
	}
    .tour-destination-popup ol li {
        min-width: 9rem;
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap;
    }
	.tour-destination-popup ol li::before{
		content: counter(li) ". ";
    	counter-increment: li;
	}
    .tour-destination-popup ol {
        gap: 1rem;
		counter-reset: li;
    }

    #video-banner-pc {
        display: block !important;
        pointer-events: none;
        width: 100vw;
        height: 56.25vw;
        /* 16:9 aspect ratio - calculate based on browser aspect ratio */
        max-width: 100%;
        max-height: 177.78vh;
        /* To maintain the 16:9 aspect ratio - calculate based on browser aspect ratio */
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
}
	
	#book-success{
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
/* 		visibility: hidden; */
		background-color: rgba(0, 0, 0, 0.5);
		transition: all 0.5s;
/* 		opacity: 0; */
	}
	#book-success > div {
		position: relative;
	}
	#book-success > div img:last-child {
		position: absolute;
		top: 5%;
		right: 3%;
		cursor: pointer;
	}
	
	@media screen and (min-width: 768px) and (max-width: 1023px){
		.banner-search-tour-input-title span,
		.banner-search-tour-input-label,
		.banner-button-search-tour,
		.why-we-are-item-title,
		.tour-info-detail-item > span,
		.tour-info-description.pc>p,
		.customize-your-tour-text p,
		.available-join .available-join-section-des p,
		.our-motobike-slide-right ul,
		.tour-guide-header p:not(.section-title),
		.maybeYdkSwiper .swiper-slide .maybeYdk-title, .maybe-ydk-item .maybeYdk-title,
		.faq-item span,
		.content-faq,
		.best-vietname-mb p,
		.best-vietname-mb li{
			font-size: 1.3rem !important;
		}
		
		.banner-search-tour-input-choose li,
		.why-we-are-item-description,
		.btn-global,
		.tourList-category-short-description > div p,
		.tourList-category-short-description-item span,
		.tourList-category-short-description .year, .tourList-category-short-description .percent{
			font-size: 1.2rem !important;
		}
		.why-we-are-item-title{
			height:45px;
		}
		.why-we-are button{
			width: 10.6875rem !important;
    		height: 3.75rem !important;
			font-size: 1.2rem !important;
		}
		.about-mte-description-item p{
			font-size: 1.25rem !important;
		}
		.popularTours .main-picture{
			height: 37.1875rem !important;
		}
		.contact-btn svg,
		.detail-btn svg{
			display: none;
		}
		.our-motorbikes-arrow2{
			top: unset !important;
			bottom: 0.75rem;
		}
	}
	#video-banner-pc iframe{
		width: 100%;
		height: 100%;
	}
</style>
<main>
	<?php
		if($vpc_TxnResponseCode == 0){
	?>
	<div id="book-success">
		<div>
			<img src="/wp-content/uploads/2024/02/POPUP-Booking-successful.svg" alt="success">
			<img src="/wp-content/uploads/2024/02/MENU.svg" alt="close">
		</div>
	</div>
	<?php }?>
<!--     <h1 class="hidden-h1">
        Motorbike Tour Expert - Best Vietnam Motorcycle Tour
    </h1> -->
    <div class="homepage-banner banner-trigger">
        <div class="swiper homepageBannerSwiper" id="id-homepage-banner">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    
					<?php
						$banner = get_field('banner');
						$videoPc = isset($banner['video_pc']) ? $banner['video_pc'] : "";
						$videoMobile = isset($banner['video_mobile']) ? $banner['video_mobile'] : "";
						$imageVideo = isset($banner['image_video']) ? $banner['image_video'] : ""
						
					?>
					<div id="video-banner-pc"  class="youtube-video-banner" video-id-pc="<?php echo $videoPc;?>" video-id-mobile="<?php echo $videoMobile;?>">
						<img src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/z4819316269382_4469f72940e21570e09057286e03ac8a-1.jpg" alt="banner" />
						</div>
                </div>
				<?php
					
						foreach($banner['banner_slider'] as $banners){
							$imageNomal = isset($banners['image']) ? $banners['image'] : "";
							$imageMax = isset($banners['image_max_768']) ? $banners['image_max_768'] : "";
							$imageMin = isset($banners['image_min_768']) ? $banners['image_min_768'] : "";
				?>
                <div class="swiper-slide">
                    <picture>
                        <source media="(min-width: 768px)"
                            srcset="<?php echo $imageMin; ?>">
                        <source media="(max-width: 767px)"
                            srcset="<?php echo $imageMax; ?>">
                        <img src="<?php echo $imageNomal; ?>"
                            alt="banner">
                    </picture>
                </div>
				<?php }?>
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
            <img loading="lazy"
                src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/12/logo-travel-choice.svg" alt="image" />
        </div>

        <div class="banner-search-tour">
            <div class="banner-search-tour-input our-tour">
                <div class="banner-search-tour-input-title">
                    <img loading="lazy" src="/wp-content/uploads/2024/01/Component-148.svg" alt ='icon' />
                    <img loading="lazy"
                        src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/bikeicon.svg" alt ='icon' />
                    <span> Our Tours </span>
                </div>
                <div class="banner-search-tour-input-label">
                    <span>Choose Our Tour</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                        <path
                            d="M8.50323 8.1955L5.38183 5.22614C5.22339 5.07527 5.02961 5 4.80052 5C4.57144 5 4.37776 5.07529 4.21934 5.22614L3.73758 5.68431C3.57921 5.83495 3.5 6.01932 3.5 6.23718C3.5 6.45504 3.57921 6.63932 3.73758 6.79019L7.9187 10.7739C8.07714 10.9246 8.27089 11 8.50001 11C8.72913 11 8.92273 10.9246 9.08123 10.7739L13.2624 6.79021C13.4208 6.63934 13.5 6.45508 13.5 6.2372C13.5 6.01932 13.4208 5.83497 13.2624 5.68433L12.7807 5.22616C12.6223 5.07529 12.4297 5.00002 12.2026 5.00002C11.9757 5.00002 11.7809 5.07531 11.6182 5.22616L8.50323 8.1955Z"
                            fill="#C5C5C5" />
                    </svg>
                </div>
                <ul class="banner-search-tour-input-choose">
                    <?php
                    $terms = get_terms(array('taxonomy' => 'our-tour', 'hide_empty' => false));
                    foreach ($terms as $cat) {
                    ?>
                    <li><?= $cat->name ?></li>
                    <?php } ?>
                </ul>
            </div>
            <div class="banner-search-tour-input start">
                <div class="banner-search-tour-input-title">
                    <img loading="lazy" src="/wp-content/uploads/2024/01/Component-148.svg" alt ='icon'>
                    <img loading="lazy"
                        src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/bikeicon.svg" alt ='icon'>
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
                    <img loading="lazy" src="/wp-content/uploads/2024/01/Group-23.svg" alt ='icon'>
                    <img loading="lazy"
                        src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/bikeicon.svg" alt ='icon'>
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
                    <img loading="lazy" src="/wp-content/uploads/2024/01/Group-24.svg" alt ='icon' />
                    <img loading="lazy"
                        src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/bikeicon.svg" alt ='icon' />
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
                ?>
                <div class="why-we-are-item">
                    <p class="why-we-are-item-title"><?php echo $row['title']; ?></p>
                    <img loading="lazy" class="why-we-are-item-img" src="<?php echo esc_url($image); ?>"
                        alt="<?php echo esc_attr($image); ?>" />
                    <div class="why-we-are-item-line"></div>
                    <p class="why-we-are-item-description">
                        <?php echo $row['description']; ?>
                    </p>
                </div>
                <?php }
                } ?>
            </div>
            <button>
                <a href="/tour">VIEW ALL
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
                                <a href="/tour">Our Tours</a>
                            </button>
                            <button class="about-button-secondary btn-global">
                                <a href="/about-us"
                                    >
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
							<div class="youtube-video" data-video-id="HamwNSmcm08" data-src="https://www.youtube.com/embed/<?php echo($description['link_video']);?>?autoplay=1&loop=1&playlist=<?php echo($description['link_video']);?>">
							  <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Rectangle-34625053.png" alt="Video Thumbnail">
							<svg xmlns="http://www.w3.org/2000/svg" width="61" height="43" viewBox="0 0 61 43" fill="none">
                                <rect x="19.4062" y="11.2148" width="21.5991" height="21.5991" fill="white"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M50.844 42.4282H9.69809C4.42 42.4282 0.101562 38.0925 0.101562 32.7932V10.3352C0.101562 5.03594 4.42 0.700195 9.69809 0.700195H50.844C56.1221 0.700195 60.4405 5.03594 60.4405 10.3352V32.7932C60.4405 38.0925 56.1221 42.4282 50.844 42.4282ZM23.388 13.3537V31.1748L38.9864 22.1146L23.388 13.3537Z" fill="#E43535"/>
                            </svg>	
						</div>
                    </div>
                </div>
                <div class="about-mte-right">
                    <img loading="lazy" alt="map"
                        src="https://motorbiketourexpert.com/demo/wp-content/uploads/2024/01/Property-1Group-1000004112.svg" />
						<a href="/sapa-trekking/">SaPa</a>
						<a href="/ha-giang-motorbike-tours/">Ha Giang</a>
						<a href="/cao-bang-motorbike-tours/">Cao Bang</a>
						<a href="/hanoi-day-trips/">Ha Noi Capital</a>
						<a href="/10-things-to-do-in-hue/">Hue</a>
						<a href="/hoi-an-motorbike-tours/">Hoi An</a>
						<a href="/motorcycle-gear/">Central Highland <br> (Tay Nguyen)</a>
						<a href="/things-to-do-in-ho-chi-minh/">Ho Chi Minh City</a>
						<a href="/good-and-bad-things-in-vietnam">Mekong Delta</a>
						<a href="/day-trips-from-ho-chi-minh-city">Ho Chi Minh trail</a>
						<span>Hoang Sa islands <br> (Vietnam)</span>
						<span>Truong Sa islands <br> (Vietnam)</span>
                </div>
                <div class="about-mte-vid-mobile">
                    <div class="youtube-video" data-video-id="HamwNSmcm08" data-src="https://www.youtube.com/embed/<?php echo($description['link_video']);?>?autoplay=1&loop=1&playlist=<?php echo($description['link_video']);?>">
							  <img src="https://motorbike.okhub-tech.com/wp-content/uploads/2024/01/Rectangle-34625053.png" alt="Video Thumbnail">
							<svg xmlns="http://www.w3.org/2000/svg" width="61" height="43" viewBox="0 0 61 43" fill="none">
                                <rect x="19.4062" y="11.2148" width="21.5991" height="21.5991" fill="white"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M50.844 42.4282H9.69809C4.42 42.4282 0.101562 38.0925 0.101562 32.7932V10.3352C0.101562 5.03594 4.42 0.700195 9.69809 0.700195H50.844C56.1221 0.700195 60.4405 5.03594 60.4405 10.3352V32.7932C60.4405 38.0925 56.1221 42.4282 50.844 42.4282ZM23.388 13.3537V31.1748L38.9864 22.1146L23.388 13.3537Z" fill="#E43535"/>
                            </svg>	
						</div>
                </div>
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
            <a href="/" target="_blank">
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

            <a href="/tour" class="view-all">
                <span>View All</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="57" height="12" viewBox="0 0 57 12" fill="none">
                    <path d="M55.9209 6L50.9209 1M55.9209 6L50.9209 11M55.9209 6H1.07812" stroke="#262626"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
            <img loading="lazy" class="ppTour-tripad-logo"
                src="/wp-content/uploads/2024/01/Frame-1000005033.webp" alt="logo"/>
        </div>
    </div>
    <div class="tourList">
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
        <div class="tourList-category" style="display: flex">
            <div class="tourList-category-left">
                <h2 class="tourList-category-title section-title">
                    Challenging Level Tours
                </h2>
                <div class="tourList-category-left-container">
                    <img loading="lazy" data-lazyloaded="1"
                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="arrow-down"
                        data-src="/wp-content/uploads/2023/11/arrowdown.svg"
                        alt="" /><noscript><img loading="lazy" class="arrow-down"
                            src="/wp-content/uploads/2023/11/arrowdown.svg"
                            alt="" /></noscript>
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
                                    <img loading="lazy" data-lazyloaded="1" alt="icon"
                                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                        data-src="/wp-content/uploads/2023/11/freedomicon.svg" /><noscript><img
                                            loading="lazy"
                                            src="/wp-content/uploads/2023/11/freedomicon.svg" /></noscript>
                                    <span> Riding skill levels: </span>
                                </div>
                                <span class="year"><?php echo $skill_levels; ?> </span>
                            </div>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img loading="lazy" data-lazyloaded="1" alt="icon"
                                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                        data-src="/wp-content/uploads/2023/11/ROAD.svg" /><noscript><img alt="icon"
                                            loading="lazy"
                                            src="/wp-content/uploads/2023/11/ROAD.svg" /></noscript>
                                    <span> Offroad: </span>
                                </div>
                                <span><?php echo $level; ?></span>
                            </div>
                        </div>
                        <!--             <a class="btn-global" href="<?php echo get_term_link($term); ?>" > View all </a> -->
                        <a class="btn-global" href="/tour/?level=CHALLENGING"> View all </a>

                    </div>
                </div>
            </div>
            <div class="swiper tourListSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-9d9c2738fd7f4eb4" aria-live="polite">
                    <?php echo do_shortcode("[challenging_tour]"); ?>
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
                <?php echo do_shortcode("[challenging_tour_hover]"); ?>
            </div>
        </div>
        <div class="tourList-category">
            <div class="tourList-category-left">
                <h2 class="tourList-category-title section-title">
                    MODERATE LEVEL TOURS
                </h2>
                <div class="tourList-category-left-container">
                    <img loading="lazy" data-lazyloaded="1"
                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="arrow-down"
                        data-src="/wp-content/uploads/2023/11/arrowdown.svg"
                        alt="icon" /><noscript><img loading="lazy" class="arrow-down"
                            src="/wp-content/uploads/2023/11/arrowdown.svg"
                            alt="" /></noscript>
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
                                    <img loading="lazy" data-lazyloaded="1" alt="icon"
                                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                        data-src="/wp-content/uploads/2023/11/freedomicon.svg" /><noscript><img
                                            loading="lazy"
                                            src="/wp-content/uploads/2023/11/freedomicon.svg" /></noscript>
                                    <span> Riding skill levels: </span>
                                </div>
                                <span class="year"><?php echo $skill_levels; ?> </span>
                            </div>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img loading="lazy" data-lazyloaded="1" alt="icon"
                                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                        data-src="/wp-content/uploads/2023/11/ROAD.svg" /><noscript><img
                                            loading="lazy"
                                            src="/wp-content/uploads/2023/11/ROAD.svg" /></noscript>
                                    <span> Offroad: </span>
                                </div>
                                <span><?php echo $level; ?></span>
                            </div>
                        </div>
                        <!--             <a class="btn-global" href="<?php echo get_term_link($term); ?>" target="_blank"> View all </a> -->
                        <a class="btn-global" href="/tour/?level=AVERAGE"> View all </a>
                    </div>
                </div>
            </div>
            <div class="swiper tourListSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-9d9c2738fd7f4eb4" aria-live="polite">
                    <?php echo do_shortcode("[average_tour]"); ?>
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
                <?php echo do_shortcode("[average_tour_hover]"); ?>
            </div>
        </div>
        <div class="tourList-category">
            <div class="tourList-category-left">
                <h2 class="tourList-category-title section-title">Chill Level Tours</h2>
                <div class="tourList-category-left-container">
                    <img loading="lazy" data-lazyloaded="1"
                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="arrow-down"
                        data-src="/wp-content/uploads/2023/11/arrowdown.svg"
                        alt="icon" /><noscript><img loading="lazy" class="arrow-down"
                            src="/wp-content/uploads/2023/11/arrowdown.svg"
                            alt="icon" /></noscript>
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
                                    <img loading="lazy" data-lazyloaded="1" alt="icon"
                                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                        data-src="/wp-content/uploads/2023/11/freedomicon.svg" /><noscript><img
                                            loading="lazy"
                                            src="/wp-content/uploads/2023/11/freedomicon.svg" /></noscript>
                                    <span> Riding skill levels: </span>
                                </div>
                                <span class="year"><?php echo $skill_levels; ?> </span>
                            </div>
                            <div>
                                <div class="tourList-category-short-description-item">
                                    <img loading="lazy" data-lazyloaded="1" alt="icon"
                                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                        data-src="/wp-content/uploads/2023/11/ROAD.svg" /><noscript><img
                                            loading="lazy"
                                            src="/wp-content/uploads/2023/11/ROAD.svg" /></noscript>
                                    <span> Offroad: </span>
                                </div>
                                <span><?php echo $level; ?></span>
                            </div>
                        </div>
                        <!--             <a class="btn-global" href="<?php echo get_term_link($term); ?>" target="_blank"> View all </a> -->
                        <a class="btn-global" href="/tour/?level=CHILL"> View all </a>
                    </div>
                </div>
            </div>
            <div class="swiper tourListSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-9d9c2738fd7f4eb4" aria-live="polite">
                    <?php echo do_shortcode("[chill_tour]"); ?>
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
                <?php echo do_shortcode("[chill_tour_hover]"); ?>
            </div>
        </div>
    </div>
    <div class="customize-your-tour">
        <div class="customize-your-tour-overlay"></div>
        <img loading="lazy" data-lazyloaded="1" alt="" src="<?php echo esc_url(get_field('image_customize')); ?>"
            class="customize-your-tour-img-absolute" />
        <div class="box-container">
            <div class="customize-your-tour-text">
                <h2 class="section-title">
                    <?php echo esc_html(get_field('title_customize')); ?>
                </h2>
                <img loading="lazy" src="/wp-content/uploads/2024/01/Frame-1000005357.png" alt="icon" />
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
    <div class="available-join">
        <h2 class="section-title">AVAILABLE TOURS TO JOIN</h2>
        <div class="available-join-section-des">
            <p>
                We primarily organize private tours based on our clients' preferred
                dates. However, if you travel alone or prefer to tour with other riders,
                you can join one of our listed available tours with set departure dates
                below
            </p>
        </div>
        <div class="available-join-time box-container">
            <div class="available-join-time-heading">
                <span class="available-join-year" year="<?php echo ($year - 1) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                        <path d="M2.5 8.00033L5.83333 11.3337M2.5 8.00033L5.83333 4.66699M2.5 8.00033H14.5"
                            stroke="#F96515" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round">
                        </path>
                    </svg>
                    <?= $year - 1 ?>
                </span>
                <span class="available-join-year" year="<?php echo $year; ?>">
                    <?= $year ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M21 12L16 17M21 12L16 7M21 12H3" stroke="#6A6A6A" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
            <div class="available-join-time-list">
                <div class="dot-line-horizoltal">
                    <img loading="lazy" data-lazyloaded="1" alt="icon"
                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                        data-src="/wp-content/uploads/2023/12/Line-422.svg" /><noscript><img
                            loading="lazy"
                            src="/wp-content/uploads/2023/12/Line-422.svg" /></noscript>
                </div>
                <div class="available-join-time-list-wrapper">
                    <div class="available-join-time-item" month="thang-1" mon="1">
                        <div class="available-join-time-item-wrapper">
                            <div>Jan</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" alt="icon"
                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                data-src="/wp-content/uploads/2023/11/mtbwwhite.svg" /><noscript><img
                                    loading="lazy"
                                    src="/wp-content/uploads/2023/11/mtbwwhite.svg" /></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="thang-2" mon="2">
                        <div class="available-join-time-item-wrapper">
                            <div>Feb</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" alt="icon"
                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                data-src="/wp-content/uploads/2023/11/mtbwwhite.svg" /><noscript><img
                                    loading="lazy"
                                    src="/wp-content/uploads/2023/11/mtbwwhite.svg" /></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="thang-3" mon="3">
                        <div class="available-join-time-item-wrapper">
                            <div>Mar</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" alt="icon"
                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                data-src="/wp-content/uploads/2023/11/mtbwwhite.svg" /><noscript><img
                                    loading="lazy"
                                    src="/wp-content/uploads/2023/11/mtbwwhite.svg" /></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="thang-4" mon="4">
                        <div class="available-join-time-item-wrapper">
                            <div>Apr</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" alt="icon"
                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                data-src="/wp-content/uploads/2023/11/mtbwwhite.svg" /><noscript><img
                                    loading="lazy"
                                    src="/wp-content/uploads/2023/11/mtbwwhite.svg" /></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="thang-5" mon="5">
                        <div class="available-join-time-item-wrapper">
                            <div>May</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" alt="icon"
                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                data-src="/wp-content/uploads/2023/11/mtbwwhite.svg" /><noscript><img
                                    loading="lazy"
                                    src="/wp-content/uploads/2023/11/mtbwwhite.svg" /></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="thang-6" mon="6">
                        <div class="available-join-time-item-wrapper">
                            <div>Jun</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" alt="icon"
                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                data-src="/wp-content/uploads/2023/11/mtbwwhite.svg" /><noscript><img
                                    loading="lazy"
                                    src="/wp-content/uploads/2023/11/mtbwwhite.svg" /></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="thang-7" mon="7">
                        <div class="available-join-time-item-wrapper">
                            <div>Jul</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" alt="icon"
                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                data-src="/wp-content/uploads/2023/11/mtbwwhite.svg" /><noscript><img
                                    loading="lazy"
                                    src="/wp-content/uploads/2023/11/mtbwwhite.svg" /></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="thang-8" mon="8">
                        <div class="available-join-time-item-wrapper">
                            <div>Aug</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" alt="icon"
                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                data-src="/wp-content/uploads/2023/11/mtbwwhite.svg" /><noscript><img
                                    loading="lazy"
                                    src="/wp-content/uploads/2023/11/mtbwwhite.svg" /></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="thang-9" mon="9">
                        <div class="available-join-time-item-wrapper">
                            <div>Sep</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" alt="icon"
                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                data-src="/wp-content/uploads/2023/11/mtbwwhite.svg" /><noscript><img
                                    loading="lazy"
                                    src="/wp-content/uploads/2023/11/mtbwwhite.svg" /></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="thang-10" mon="10">
                        <div class="available-join-time-item-wrapper">
                            <div>Oct</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" alt="icon"
                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                data-src="/wp-content/uploads/2023/11/mtbwwhite.svg" /><noscript><img
                                    loading="lazy"
                                    src="/wp-content/uploads/2023/11/mtbwwhite.svg" /></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="thang-11" mon="11">
                        <div class="available-join-time-item-wrapper">
                            <div>Nov</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" alt="icon"
                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                data-src="/wp-content/uploads/2023/11/mtbwwhite.svg" /><noscript><img
                                    loading="lazy"
                                    src="/wp-content/uploads/2023/11/mtbwwhite.svg" /></noscript>
                        </div>
                    </div>
                    <div class="available-join-time-item" month="thang-12" mon="12">
                        <div class="available-join-time-item-wrapper">
                            <div>Dec</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="8" viewBox="0 0 9 8" fill="none">
                                <circle cx="4.5" cy="4" r="4" fill="#A9A9A9"></circle>
                            </svg>
                            <img loading="lazy" data-lazyloaded="1" alt="icon"
                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                data-src="/wp-content/uploads/2023/11/mtbwwhite.svg" /><noscript><img
                                    loading="lazy"
                                    src="/wp-content/uploads/2023/11/mtbwwhite.svg" /></noscript>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php echo do_shortcode("[content_join_tour]"); ?>
		<button>
			<a href="/callendar">See All</a>
		</button>
    </div>
    <div class="amazing-destinations">
        <h2 class="amazing-destinations-title section-title">
            AMAZING DESTINATIONS
        </h2>
        <div class="amazing-destinations-select box-container">
            <div class="amazing-destinations-input">
                <div class="amazing-destinations-input-title">DISCOVER</div>
                <div class="amazing-destinations-input-selected discover">
                    <?php $term = get_terms(array('taxonomy' =>
                    'discover', 'hide_empty' => false)) ?>
                    <span><?= $term[0]->name ?? '' ?></span>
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
                    <?php $term = get_terms(array('taxonomy' =>
                    'trail', 'hide_empty' => false)) ?>
                    <span data-slug="<?= $term[0]->slug  ?? '' ?>"><?= $term[0]->name ?? '' ?></span>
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
                    <?php $term = get_terms(array('taxonomy' =>
                    'experience', 'hide_empty' => false)); ?>
                    <span data-slug="<?= $term[0]->slug  ?? '' ?>"><?= $term[0]->name ?? '' ?></span>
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
            <div class="loader"></div>
        </div>
        <button class="btn-global">
            <a href="/destination/">SEE ALL</a>
        </button>
    </div>
    <div class="our-motobikes">
        <img loading="lazy" data-lazyloaded="1" alt="line"
            src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="our-motorbikes-arrow1"
            data-src="/wp-content/uploads/2023/11/mtarrow1.svg" /><noscript><img
                loading="lazy" class="our-motorbikes-arrow1"
                src="/wp-content/uploads/2023/11/mtarrow1.svg" /></noscript>
        <img loading="lazy" data-lazyloaded="1" alt="line"
            src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="our-motorbikes-arrow2"
            data-src="/wp-content/uploads/2023/11/mtarrow2.svg" /><noscript><img
                loading="lazy" class="our-motorbikes-arrow2"
                src="/wp-content/uploads/2023/11/mtarrow2.svg" /></noscript>
        <div class="our-motobikes-header box-container">
            <h2 class="section-title">WE CARE OUR MOTORBIKES</h2>
            <p class="our-motorbikes-title2-mobile">
                LIKE THE WAY WE CARE OUR CUSTOMERS
            </p>
            <button class="btn-global">
                <a href="/our-bikes">VIEW ALL</a>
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
                    <img loading="lazy" data-lazyloaded="1" alt="icon"
                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                        data-src="/wp-content/uploads/2023/11/image-1815.svg" /><noscript><img
                            loading="lazy"
                            src="/wp-content/uploads/2023/11/image-1815.svg" /></noscript>
                </button>
            </a>
        </div>
        <div class="tripadvisor-container" style="margin-top: 1.75rem">
            <div class="ti-widget ti-trip" data-layout-id="4" data-set-id="light-background" data-pid=""
                data-pager-autoplay-timeout="6" data-review-target-width="300" data-language="en" style="">
                <div class="ti-widget-container ti-col-3">
                    <div class="ti-reviews-container">
                        <div class="ti-controls" style="">
                            <div class="ti-next" style="display: block"></div>
                            <div class="ti-prev" style="display: block"></div>
                        </div>
                        <div class="ti-reviews-container-wrapper">
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img">
                                            <img loading="lazy" data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                data-src="https://media-cdn.tripadvisor.com/media/photo-m/1280/2a/e1/e5/df/gewan58.jpg"
                                                alt="_gewan58" /><noscript><img loading="lazy"
                                                    src="https://media-cdn.tripadvisor.com/media/photo-m/1280/2a/e1/e5/df/gewan58.jpg"
                                                    alt="_gewan58" /></noscript>
                                        </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name">_gewan58</div>
                                            <div class="ti-date">2023-11-25</div>
                                        </div>
                                    </div>
                                    <span class="ti-stars"><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style="">
                                        <strong>Ten day tour of the Mekong Delta including Phu Quoc
                                            Island</strong><br />Another fantastic adventure in Vietnam with Motor
                                        Bike Tour Expert. As always the ten day tour of the Delta
                                        was very well organised. Our tour guide Loc was very
                                        knowledgeable about the Delta region and went above and
                                        beyond to ensure we had a great experience. Amazing scenery,
                                        delicious food, fantastic hospitality from the friendliest
                                        people. Thanks again Chung Can @ Motor Bike Tour Expert.
                                    </div>
                                    <span class="ti-read-more" data-container=".ti-review-content"
                                        data-collapse-text="Hide" data-open-text="Read more"
                                        style="opacity: 0; pointer-events: none; display: none"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img">
                                            <img loading="lazy" data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/f1/42/default-avatar-2020-20.jpg"
                                                alt="Tloins" /><noscript><img loading="lazy"
                                                    src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/f1/42/default-avatar-2020-20.jpg"
                                                    alt="Tloins" /></noscript>
                                        </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name">Tloins</div>
                                            <div class="ti-date">2023-11-22</div>
                                        </div>
                                    </div>
                                    <span class="ti-stars"><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star e"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style="">
                                        <strong>Vietnam Motorbike Expert: the best in VN</strong><br />We, The Leo Boys,
                                        have ridden extensively in SE Asia
                                        since 2008: Thailand, Cambodia Lao and Viet Nam. The team at
                                        Motorbike Tour Expert are the most welcoming, competent and
                                        accommodating organisation we have dealt with in all that
                                        time. They are the first people we contact when considering
                                        our next adventure: they have never disappointed. We know
                                        what we are getting: good accommodation, good bikes and
                                        expert guides. We have eliminated the downside, and now only
                                        deal with them. We just don't need to take chances any more,
                                        because we just ride with these guys. Thanks, Chung.. as
                                        always!
                                    </div>
                                    <span class="ti-read-more" data-container=".ti-review-content"
                                        data-collapse-text="Hide" data-open-text="Read more"
                                        style="opacity: 0; pointer-events: none; display: none"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img">
                                            <img loading="lazy" data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/ea/b2/default-avatar-2020-69.jpg"
                                                alt="curtis5425" /><noscript><img loading="lazy"
                                                    src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/ea/b2/default-avatar-2020-69.jpg"
                                                    alt="curtis5425" /></noscript>
                                        </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name">curtis5425</div>
                                            <div class="ti-date">2023-11-21</div>
                                        </div>
                                    </div>
                                    <span class="ti-stars"><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style="">
                                        <strong>10 day trip Mekong Delta and Phu Quoc Island</strong><br />Absolutely
                                        fantastic 10 day trip to Mekong Delta and
                                        Phu Quoc Island. As always with these guys, a very friendly
                                        and knowledgeable guide, excellent accommodation, and
                                        wonderful food. Lots of laughs and some stunning scenery
                                        along the way. Thank you Chung for once again providing a
                                        truly memorable trip. If your considering a motorcycle tour
                                        in Vietnam these guys should be your 1st choice
                                    </div>
                                    <span class="ti-read-more" data-container=".ti-review-content"
                                        data-collapse-text="Hide" data-open-text="Read more"
                                        style="opacity: 0; pointer-events: none; display: none"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img">
                                            <img loading="lazy" data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/ee/10/default-avatar-2020-8.jpg"
                                                alt="Kevin C" /><noscript><img loading="lazy"
                                                    src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/ee/10/default-avatar-2020-8.jpg"
                                                    alt="Kevin C" /></noscript>
                                        </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name">Kevin C</div>
                                            <div class="ti-date">2023-11-17</div>
                                        </div>
                                    </div>
                                    <span class="ti-stars"><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style="">
                                        <strong>Best tour I've been on</strong><br />Such an amazing
                                        ride. Johnny, our guide, was awesome. Super knowledgeable,
                                        friendly, and a great rider. The food was delicious and the
                                        accomodations were comfortable. Hope to come back and do it
                                        again.
                                    </div>
                                    <span class="ti-read-more" data-container=".ti-review-content"
                                        data-collapse-text="Hide" data-open-text="Read more"
                                        style="opacity: 0; pointer-events: none; display: none"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img">
                                            <img loading="lazy" data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/e2/81/default-avatar-2020-43.jpg"
                                                alt="Evan L" /><noscript><img loading="lazy"
                                                    src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/e2/81/default-avatar-2020-43.jpg"
                                                    alt="Evan L" /></noscript>
                                        </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name">Evan L</div>
                                            <div class="ti-date">2023-11-17</div>
                                        </div>
                                    </div>
                                    <span class="ti-stars"><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style="">
                                        <strong>Perfect experience in vietnam</strong><br />One of
                                        the best experiences of my life. Everything is handled
                                        perfectly, from meals, to where you stay. Johnny was our
                                        guide and was excellence in every way. I would suggest this
                                        company to anyone, they go above and beyond for you.
                                    </div>
                                    <span class="ti-read-more" data-container=".ti-review-content"
                                        data-collapse-text="Hide" data-open-text="Read more"
                                        style="opacity: 0; pointer-events: none; display: none"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img">
                                            <img loading="lazy" data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/e7/3d/default-avatar-2020-55.jpg"
                                                alt="Michael R" /><noscript><img loading="lazy"
                                                    src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/e7/3d/default-avatar-2020-55.jpg"
                                                    alt="Michael R" /></noscript>
                                        </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name">Michael R</div>
                                            <div class="ti-date">2023-11-09</div>
                                        </div>
                                    </div>
                                    <span class="ti-stars"><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style="">
                                        <strong>Amazing experience through North Vietnam</strong><br />We did the 4 day
                                        trip through north vietnam and I
                                        cannot recommend this company enough. Everything was
                                        absolutely perfect and our guides Kim and Tu were absolutely
                                        amazing with how they handled and took care of our group.
                                        Everywhere we stayed we felt so welcome and there was never
                                        an issue on the tour or with the service this company
                                        provided. I can't thank you enough for the memories that we
                                        now have and the friends we made along the way. I'm already
                                        looking at planning another trip next year. Thank you again
                                        and I cannot recommend this company anymore highly for their
                                        service.
                                    </div>
                                    <span class="ti-read-more" data-container=".ti-review-content"
                                        data-collapse-text="Hide" data-open-text="Read more"
                                        style="opacity: 0; pointer-events: none; display: none"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img">
                                            <img loading="lazy" data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/f0/d5/default-avatar-2020-17.jpg"
                                                alt="Scott (Canada)" /><noscript><img loading="lazy"
                                                    src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/f0/d5/default-avatar-2020-17.jpg"
                                                    alt="Scott (Canada)" /></noscript>
                                        </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name">Scott (Canada)</div>
                                            <div class="ti-date">2023-11-08</div>
                                        </div>
                                    </div>
                                    <span class="ti-stars"><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style="">
                                        <strong>Spectacular Trip</strong><br />Another amazing trip.
                                        This is my third time using Motorbike Tour Expert while in
                                        Vietnam and they did not disappoint. Chung quickly replied
                                        to any questions we had and helped customize a 10 day trip
                                        to meet our requirements and schedule. I cannot say enough
                                        about our guide, Kim. He was excellent and found some
                                        amazing Homestays with lots of character for us to stay at.
                                        Kiim took us on some spectacular roads and scenic locations.
                                        We met many friendly locals during our tour and Kim answered
                                        our many questions and provided information on Vietnam
                                        culture, history, and way of life, all of which added to our
                                        trip experience. Looking forward to coming back again for
                                        another trip and would highly recommend Vietnam Motorbike
                                        Tour Expert.
                                    </div>
                                    <span class="ti-read-more" data-container=".ti-review-content"
                                        data-collapse-text="Hide" data-open-text="Read more"
                                        style="opacity: 0; pointer-events: none; display: none"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img">
                                            <img loading="lazy" data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/eb/a3/default-avatar-2020-38.jpg"
                                                alt="Agnar Þór B" /><noscript><img loading="lazy"
                                                    src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/eb/a3/default-avatar-2020-38.jpg"
                                                    alt="Agnar Þór B" /></noscript>
                                        </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name">Agnar Þór B</div>
                                            <div class="ti-date">2023-11-04</div>
                                        </div>
                                    </div>
                                    <span class="ti-stars"><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style="">
                                        <strong>Vietnam Motorbike Tour Expert ! Johnny and crew thank for
                                            Awesome Time Okt 2023</strong><br />Thank for the fun times and incredible
                                        memories. I
                                        will cherish them forever.Vietnam Motorbike Tour Expert !
                                        Johnny and my man Too and crew "a fantastic team and perfect
                                        and professional.Watch for others Bikers 100% . 10 friends
                                        from Iceland and we explore Víetnam and the beautiful
                                        people, places and wonders of our diverse home called earth.
                                        Fantastic and great adventure. Love it and - I will never
                                        forget this experience. Awesome Time Víetnam and my new
                                        besties Johnny and Too. :) I hope to see you guys next year
                                        for more fun. A life-time adventure! You are one ride away
                                        from a good mood go for it :) Best Regard Aggi Sly.
                                    </div>
                                    <span class="ti-read-more" data-container=".ti-review-content"
                                        data-collapse-text="Hide" data-open-text="Read more"
                                        style="opacity: 0; pointer-events: none; display: none"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img">
                                            <img loading="lazy" data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/f2/eb/default-avatar-2020-27.jpg"
                                                alt="Wanderer64919401338" /><noscript><img loading="lazy"
                                                    src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/f2/eb/default-avatar-2020-27.jpg"
                                                    alt="Wanderer64919401338" /></noscript>
                                        </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name">Wanderer64919401338</div>
                                            <div class="ti-date">2023-11-03</div>
                                        </div>
                                    </div>
                                    <span class="ti-stars"><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style="">
                                        <strong>12 Day Northern Vietnam Loop</strong><br />We did
                                        the 12 day loop and it exceeded our expectations. Northern
                                        Vietnam is a place that everyone should see. This trip was
                                        such an amazing way to explore this beautiful place, because
                                        it allowed us to get off the beaten path and explore little
                                        single track trails to the tops of mountains and up and down
                                        into the valley and mountaintop villages. Every day was so
                                        different, but just as beautiful as the last. Our guide Tony
                                        was amazing. He took great care of us, making sure we had
                                        good food and plenty of it and comfortable places to stay.
                                        Tony was very safe, but adventurous, so we got to experience
                                        new trails with him as he is always searching for new and
                                        better off road options. This is definitely one of the top
                                        trips we have taken, so much so, that we are thinking about
                                        how we are going to make our way back here. There are a few
                                        different other motorbike tours companies, but from our
                                        experience and the other groups we saw along the way, this
                                        was the most organized, dialed, safe, professional and
                                        adventurous trip. We would highly recommend going on this
                                        trip and would definitely ask for Tony as a guide!
                                    </div>
                                    <span class="ti-read-more" data-container=".ti-review-content"
                                        data-collapse-text="Hide" data-open-text="Read more"
                                        style="opacity: 0; pointer-events: none; display: none"><span>&nbsp;</span></span>
                                </div>
                            </div>
                            <div data-empty="0" class="ti-review-item source-Tripadvisor" style="position: relative">
                                <div class="ti-inner">
                                    <div class="ti-review-header">
                                        <div class="ti-profile-img">
                                            <img loading="lazy" data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                data-src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/e8/5b/default-avatar-2020-61.jpg"
                                                alt="GBGBGBGBGB" /><noscript><img loading="lazy"
                                                    src="https://media-cdn.tripadvisor.com/media/photo-o/1a/f6/e8/5b/default-avatar-2020-61.jpg"
                                                    alt="GBGBGBGBGB" /></noscript>
                                        </div>
                                        <div class="ti-profile-details">
                                            <div class="ti-name">GBGBGBGBGB</div>
                                            <div class="ti-date">2023-11-03</div>
                                        </div>
                                    </div>
                                    <span class="ti-stars"><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span><span
                                            class="ti-star f"></span><span class="ti-star f"></span></span>
                                    <div class="ti-review-text-container ti-review-content" style="">
                                        <strong>Amazing</strong><br />The most amazing trip, the
                                        guides Johnny and Tu really know their stuff. Everything
                                        about the trip was great. The people, the food, the whole
                                        experience was amazing. Once in a lifetime trip.
                                    </div>
                                    <span class="ti-read-more" data-container=".ti-review-content"
                                        data-collapse-text="Hide" data-open-text="Read more"
                                        style="opacity: 0; pointer-events: none; display: none"><span>&nbsp;</span></span>
                                </div>
                            </div>
                        </div>
                        <div class="ti-controls-line">
                            <div class="dot" style="width: 1px; left: 13%"></div>
                        </div>
                    </div>
                    <div class="ti-footer">
                        <div class="ti-rating-text">
                            <span class="nowrap"><strong>Tripadvisor</strong> rating score: </span><span
                                class="nowrap"><strong>5.0</strong> of 5, </span><span class="nowrap">based on
                                <strong>435 reviews</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a class="customer-satisfaction-btn-mb"
            href="https://www.tripadvisor.com.vn/Attraction_Review-g293924-d5566628-Reviews-Vietnam_Motorbike_Tour_Expert-Hanoi.html"
            target="_blank" rel="nofollow">
            <div>
                <button class="btn-global">View us on:</button>
                <button>
                    <img loading="lazy" data-lazyloaded="1" alt="icon"
                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                        data-src="/wp-content/uploads/2023/11/image-1815.svg" /><noscript><img
                            loading="lazy"
                            src="/wp-content/uploads/2023/11/image-1815.svg" /></noscript>
                </button>
            </div>
        </a>
    </div>
    <div class="airport-pickup">
        <img loading="lazy" data-lazyloaded="1" alt="image"
            src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
            data-src="/wp-content/uploads/2023/12/image-1818.webp" /><noscript><img
                loading="lazy"
                src="/wp-content/uploads/2023/12/image-1818.webp" /></noscript>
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
            <h2 class="section-title">OUR EXPERIENCED TOUR GUIDES</h2>
            <p>
                At Vietnam Motorbike Tour Expert, Tour Guides are a cheerful group that
                can show you the best places to visit, the best roads to ride, and the
                most authentic experiences to enjoy. Their knowledge and mindset will
                surprise riders while ensuring the safety, comfort, and fulfillment of
                satisfaction throughout the tour.
            </p>
            <button class="btn-global">
                <a href="/our-tour-guide/">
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
                <a href="/useful-blog">
                    SEE ALL
                </a>
            </button>
        </div>
        <div class="maybe-ydk-list">
            <div class="swiper maybeYdkSwiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-a4c1626b10e77b138" aria-live="polite">
                    <!-- loop -->
                    <?php
                    $args_my_query = array(
                        "post_type"    =>
                        "post", 'posts_per_page' => 5, 'orderby' => 'date', 'order' => 'DESC',
                    );
                    $my_query_blog = new WP_Query($args_my_query);
                    if ($my_query_blog->have_posts()) : ?>
                    <?php while ($my_query_blog->have_posts()) :
                            $my_query_blog->the_post(); ?>
                    <div class="swiper-slide">
                        <a class="overlay-blog" href="<?php the_permalink() ?>">

                        </a>
                        <img loading="lazy" data-lazyloaded="1" src="<?php the_post_thumbnail_url() ?>" width="768"
                            height="439" class="" alt="" decoding="async"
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
                            <img loading="lazy" data-lazyloaded="1" alt="road"
                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                data-src="/wp-content/uploads/2023/11/sign-road.svg"
                                alt="" />
                        </div>
                    </div>

                    <?php
                        endwhile;
                        wp_reset_postdata(); ?>
                    <?php else : ?>
                    <p><?php _e('Chưa có bài viết nào', 'flatsome'); ?></p>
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
            <!-- loop -->

            <?php
            $featured_posts = get_field('post_maybe');
            if ($featured_posts) {
                foreach ($featured_posts as $post) {
                    setup_postdata($post);

            ?>
            <div class="maybe-ydk-item">
                <a class="overlay-blog" href="<?php the_permalink() ?>"></a>
                <img loading="lazy" data-lazyloaded="1" src="<?php the_post_thumbnail_url() ?>" width="643" height="313"
                    class="" alt="" decoding="async" data-sizes="(max-width: 643px) 100vw, 643px" />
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
                    <img loading="lazy" data-lazyloaded="1"
                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                        data-src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/sign-road.svg"
                        alt="" /><noscript><img loading="lazy"
                            src="https://motorbiketourexpert.com/demo/wp-content/uploads/2023/11/sign-road.svg"
                            alt="" /></noscript>
                </div>
            </div>

            <?php }
                wp_reset_postdata();
            } ?>

            <!-- loop -->
        </div>
        <div class="button-seeall-mobile">
            <button class="btn-global">
                <a href="https://motorbiketourexpert.com/useful-blog/" target="_blank">
                    SEE ALL
                </a>
            </button>
        </div>
    </div>

    <div class="faq box-container">
        <img loading="lazy" data-lazyloaded="1" alt="fagImage"
            src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs=" class="faq-main-picture"
            data-src="/wp-content/uploads/2024/03/faqimg.webp" /><noscript><img alt="fagImage"
                loading="lazy" class="faq-main-picture"
                src="/wp-content/uploads/2023/11/faqimg.webp" /></noscript>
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
            <h2 class="section-title-mobile">
                Best Vietnam Motorbike Tour - Motorcycle Tour in Vietnam
            </h2>
            <img loading="lazy" data-lazyloaded="1" alt=""
                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                class="faq-main-picture-mobile"
                data-src="/wp-content/uploads/2023/11/faqimg.webp" /><noscript><img
                    loading="lazy" class="faq-main-picture-mobile"
                    src="/wp-content/uploads/2023/11/faqimg.webp" /></noscript>
        </div>
        <div class="best-content">
            <?php the_content() ?>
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
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?php echo get_theme_file_uri() . '/assets/js/homepage.js'; ?>"></script>
<script>
// 	document.querySelector('#book-sucess').classList.add("active");
// 	document.querySelector('#book-sucess').classList.removed("active");
</script>
<?php get_footer(); ?>