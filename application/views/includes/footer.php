
<style>
    /* Footer Section Styles */

    .footer {
        position: relative;
    }

    .footer-content {
        margin-top: 7.97rem;
        margin-left: 18.85rem;
        display: flex;
        margin-bottom: 1.46rem;
    }

    .footer-left {
        display: flex;
        flex-direction: column;
        margin-top: -0.68rem;
    }

    .footer-logo {
        width: 9.47917rem;
        height: 2.03125rem;
    }

    .footer-logo img {
        width: 9.47917rem;
        height: 2.03125rem;
    }

    .connect-title {
        font-size: 1.04167rem;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        color: #ffffff;
        margin-top: 0.99rem;
        margin-bottom: 0.94rem;
    }

    .social-links {
        display: flex;
        gap: 0.625rem;
    }

    .social-link {
        display: inline-block;
        width: 1.77083rem;
        height: 1.77083rem;
        overflow: hidden;
        transition: transform 0.3s ease;
        border-radius: 0.5rem;
    }

    .social-link:hover {
        transform: scale(1.1);
    }

    .social-link img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .footer-center {
        margin-left: 9.84rem;
        display: flex;
        gap: 7.08rem;
        margin-right: 11.09rem;
    }

    .footer-section {
        display: flex;
        flex-direction: column;
    }

    .footer-section:nth-child(2) {
        margin-top: 0.57rem;
    }

    .footer-section h3,
    .footer-section .title {
        font-family: "Inter";
        font-size: 1.04167rem;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        margin-bottom: 1.4rem;
        color: #fff;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.83rem;
    }

    .footer-links li {
        position: relative;
        display: flex;
        align-items: center;
    }

    .footer-links li svg {
        width: 0.26042rem;
        height: 0.52083rem;
    }

    .footer-links a {
        font-family: "Inter";
        font-style: normal;
        font-weight: 200;
        font-size: 0.83333rem;
        line-height: 19px;
        color: #ffffff;
        text-decoration: none;
        transition: color 0.3s ease;
        margin-left: 0.47rem;
    }

    .footer-links a:hover {
        color: #b5974f;
    }

    .back-to-top {
        display: flex;
        align-items: center;
    }

    .back-to-top-link {
        gap: 0.21rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: "Inter";
        font-style: normal;
        font-weight: 300;
        font-size: 0.83333rem;
        color: #ffffff;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        position: relative;
        overflow: hidden;
    }

    .footer-bottom {
        width: 100%;
        height: 0.05208rem;
        padding-top: 1px;
        background: linear-gradient(
                90deg,
                rgba(27, 30, 41, 0) 0%,
                #b5974f 50%,
                rgba(27, 30, 41, 0) 100%
        );
        text-align: center;
        margin: 0 auto;
    }

    .footer-bottom p {
        font-family: "Inter";
        font-style: normal;
        font-weight: 200;
        font-size: 0.83333rem;
        line-height: normal;
        color: #ffffff;
        margin: 0;
        padding-top: 1.51rem;
        padding-bottom: 1.9rem;
    }
    /* Footer Responsive */

    @media (max-width: 576px) {
        .footer {
            position: relative;
        }

        .footer-content {
            margin-top: 2rem;
            margin-left: 3.08rem;
            display: flex;
            margin-bottom: 0.78rem;
        }

        .footer-left {
            display: flex;
            flex-direction: column;
            margin-top: -0.36rem;
        }

        .footer-logo {
            width: 5.01896rem;
            height: 1.08333rem;
        }

        .footer-logo img {
            width: 5.01896rem;
            height: 1.08333rem;
        }

        .connect-title {
            font-size: 0.55557rem;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            color: #ffffff;
            margin-top: 0.53rem;
            margin-bottom: 0.5rem;
        }

        .social-links {
            display: flex;
            gap: 0.33rem;
        }

        .social-link {
            display: inline-block;
            width: 0.94307rem;
            height: 0.94443rem;
            overflow: hidden;
            transition: transform 0.3s ease;
            border-radius: 0.2rem;
        }

        .social-link:hover {
            transform: scale(1.1);
        }

        .social-link img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .footer-center {
            margin-left: 2.16rem;
            display: flex;
            gap: 1.91rem;
            margin-right: 2.25rem;
        }

        .footer-section {
            display: flex;
            flex-direction: column;
        }

        .footer-section:nth-child(2) {
            margin-top: 0.31rem;
        }

        .footer-section h3 {
            font-family: "Inter";
            font-size: 0.55557rem;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            margin-bottom: 0.75rem;
            color: #fff;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 0.44rem;
        }

        .footer-links li {
            position: relative;
            display: flex;
            align-items: center;
        }

        .footer-links li svg {
            width: 0.1387rem;
            height: 0.27776rem;
        }

        .footer-links a {
            font-family: "Inter";
            font-style: normal;
            font-weight: 200;
            font-size: 0.44443rem;
            color: #ffffff;
            text-decoration: none;
            transition: color 0.3s ease;
            margin-left: 0.28rem;
        }

        .footer-links a:hover {
            color: #b5974f;
        }

        .back-to-top {
            display: flex;
            align-items: center;
        }

        .back-to-top-link {
            gap: 0.28rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Inter";
            font-style: normal;
            font-weight: 300;
            font-size: 0.44443rem;
            color: #ffffff;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            overflow: hidden;
        }

        .footer-bottom {
            width: 100%;
            height: 0.02776rem;
            padding-top: 1px;
            background: linear-gradient(
                    90deg,
                    rgba(27, 30, 41, 0) 0%,
                    #b5974f 50%,
                    rgba(27, 30, 41, 0) 100%
            );
            text-align: center;
            margin: 0 auto;
        }

        .footer-bottom p {
            font-family: "Inter";
            font-style: normal;
            font-weight: 200;
            font-size: 0.44443rem;
            line-height: normal;
            color: #ffffff;
            margin: 0;
            padding-top: 0.81rem;
            padding-bottom: 0.81rem;
        }
    }
</style>
<footer class="footer">
    <div class="footer-content">
        <div class="footer-left">
            <div class="footer-logo">
                <img src="/assets/images/logo.png" alt="Nghiền FCO Logo" />
            </div>
            <p class="connect-title">CONNECT WITH US:</p>
            <div class="social-links">
                <a href="#" class="social-link">
                    <img src="/assets/images/icon youtube 1.svg" alt="YouTube" />
                </a>
                <a href="#" class="social-link facebook">
                    <img src="/assets/images/fb-icon.jpg" alt="Facebook" />
                </a>
                <a href="#" class="social-link">
                    <img src="/assets/images/Logo-Zalo-Arc 1.svg" alt="Zalo" />
                </a>
            </div>
        </div>

        <div class="footer-center">
            <div class="footer-section">
                <p class="title">Giới thiệu chung</p>
                <ul class="footer-links">
                    <li>
                        <div class="arrow-icon1">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="5"
                                    height="10"
                                    viewBox="0 0 5 10"
                                    fill="none"
                            >
                                <path d="M0 10V0L5 5L0 10Z" fill="#F5F5F5" />
                            </svg>
                        </div>
                        <a href="/about-us">Về chúng tôi</a>
                    </li>
                    <li>
                        <div class="arrow-icon1">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="5"
                                    height="10"
                                    viewBox="0 0 5 10"
                                    fill="none"
                            >
                                <path d="M0 10V0L5 5L0 10Z" fill="#F5F5F5" />
                            </svg>
                        </div>
                        <a href="/author/tran-tieu-phuong.html">CEO Trần Tiểu Phương</a>
                    </li>
                    <li>
                        <div class="arrow-icon1">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="5"
                                    height="10"
                                    viewBox="0 0 5 10"
                                    fill="none"
                            >
                                <path d="M0 10V0L5 5L0 10Z" fill="#F5F5F5" />
                            </svg>
                        </div>
                        <a href="/terms">Term of Service</a>
                    </li>
                    <li>
                        <div class="arrow-icon1">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="5"
                                    height="10"
                                    viewBox="0 0 5 10"
                                    fill="none"
                            >
                                <path d="M0 10V0L5 5L0 10Z" fill="#F5F5F5" />
                            </svg>
                        </div>
                        <a href="/privacy-policy">Privacy Policy</a>
                    </li>
                    <li>
                        <div class="arrow-icon1">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="5"
                                    height="10"
                                    viewBox="0 0 5 10"
                                    fill="none"
                            >
                                <path d="M0 10V0L5 5L0 10Z" fill="#F5F5F5" />
                            </svg>
                        </div>
                        <a href="/contact-us">Contact Us</a>
                    </li>
                </ul>
            </div>

            <div class="footer-section">
                <ul class="footer-links">
                    <li>
                        <div class="arrow-icon1">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="5"
                                    height="10"
                                    viewBox="0 0 5 10"
                                    fill="none"
                            >
                                <path d="M0 10V0L5 5L0 10Z" fill="#F5F5F5" />
                            </svg>
                        </div>
                        <a href="/cau-thu">Cầu thủ</a>
                    </li>
                    <!-- <li>
                        <div class="arrow-icon1">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="5"
                                    height="10"
                                    viewBox="0 0 5 10"
                                    fill="none"
                            >
                                <path d="M0 10V0L5 5L0 10Z" fill="#F5F5F5" />
                            </svg>
                        </div>
                        <a href="/team-color">Team color</a>
                    </li> -->
                    <li>
                        <div class="arrow-icon1">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="5"
                                    height="10"
                                    viewBox="0 0 5 10"
                                    fill="none"
                            >
                                <path d="M0 10V0L5 5L0 10Z" fill="#F5F5F5" />
                            </svg>
                        </div>
                        <a href="/nang-cap-the">Nâng cấp thẻ</a>
                    </li>
                    <li>
                        <div class="arrow-icon1">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="5"
                                    height="10"
                                    viewBox="0 0 5 10"
                                    fill="none"
                            >
                                <path d="M0 10V0L5 5L0 10Z" fill="#F5F5F5" />
                            </svg>
                        </div>
                        <a href="/squad-builder">Squad Builder</a>
                    </li>
                    <li>
                        <div class="arrow-icon1">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="5"
                                    height="10"
                                    viewBox="0 0 5 10"
                                    fill="none"
                            >
                                <path d="M0 10V0L5 5L0 10Z" fill="#F5F5F5" />
                            </svg>
                        </div>
                        <a href="/tax-caculator">Tính thuế</a>
                    </li>
                    <li>
                        <div class="arrow-icon1">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="5"
                                    height="10"
                                    viewBox="0 0 5 10"
                                    fill="none"
                            >
                                <path d="M0 10V0L5 5L0 10Z" fill="#F5F5F5" />
                            </svg>
                        </div>
                        <a href="/custom-card">Tạo thẻ</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>Copyright © <?=date('Y')?> Nghiền FC Online. All rights reserved</p>
    </div>
</footer>