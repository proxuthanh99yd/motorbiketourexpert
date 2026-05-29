<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package          Flatsome\Templates
 * @flatsome-version 3.16.0
 */
get_header();
?>
<style>
	*{
        padding: 0;
        margin: 0;
        box-sizing: border-box;
    }
    html{
        font-size: 1vw;
    }
    a{
        text-decoration: none;
    }
    #page404{
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.58) 20.1%, rgba(0, 0, 0, 0.80) 100%);
    }
    #page404{
        width: 100vw;
        height: 100vh;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    #page404 > img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -1;
    }
    #page404 > .content {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    #page404 > .content img {
        width: 24rem;
        height: 10rem;
    }
    #page404 > .content > p {
        color:  #F1F1F1;
        text-align: center;
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1.2;
        margin: 2.06rem 0;
    }
    #page404 > .content a {
        display: flex;
        padding: 0.9rem 1.25rem;
        justify-content: center;
        align-items: center;
        background-color: #fff;
        transition: all 0.3s;
        cursor: pointer;
    }
    #page404 > .content a > svg {
        width: 1rem;
        height: 1rem;
        transition: all 0.3s;
        margin-right: 0.5rem;
    }
    #page404 > .content a > p {
        color:  #262626;
        text-align: center;
        font-size: 0.875rem;
        transition: all 0.3s;
        font-weight: 700;
        line-height: 1.2
    }
    @media screen and (min-width: 1024px) {
        #page404 > .content a:hover {
            background: #F96515;
        }
        #page404 > .content a:hover > p {
            color: #fff
        }
        #page404 > .content a:hover > svg path{
            stroke: #fff;
        }
    }
    

    @media screen and (max-width: 767px) {
        #page404 > .content img{
            width: 65rem;
            height: 30rem;
        }
        #page404 > .content > p{
            font-size: 4.26667rem;
            letter-spacing: 0.05333rem;
            margin: 7rem 0;
        }
        #page404 > .content a{
            padding: 2.67rem 3.2rem;
            background-color: #F96515;
        }
        #page404 > .content a > p{
            font-size: 3.73333rem;
            color: #fff
        }
        #page404 > .content a > svg{
            width: 4.27rem;
            height: 4.27rem;
        }
        #page404 > .content a > svg path {
            stroke: #fff;
        }
        #page404 > .content a > svg{
            margin-right: 2.13rem;
        }
    }
</style>
		<div id="page404">
			<img src="/wp-content/uploads/2024/01/gallery1-1.jpg" alt="background">
			<div class="content">
				<img src="/wp-content/uploads/2024/03/Frame-1000006710.svg" alt="404">
				<p>OOUPS, PAGE NOT FOUND</p>
				<a href="/">
					<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
						<path d="M2 8.00033L5.33333 11.3337M2 8.00033L5.33333 4.66699M2 8.00033H14" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					  </svg>
					<p>BACK TO HOMEPAGE</p>
				</a>
			</div>
		</div>

