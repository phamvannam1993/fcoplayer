<div class="container mobile"> 
    <div class="information-wrapper">
        <div class="box-information">
            <aside class="box-sidebar">
                <div class="sidebar">
                <p class="f-title">Follow us</p>
                    <div class="social-box">
                        <div class="social-item">
                            <div class="social-left">
                            <img src="/assets/images/icon-twitter.png" alt="Twitter" class="icon">
                            <span>Twitter</span>
                            </div>
                            <div class="social-right">
                            <span>51.000</span>
                            <span class="arrow">↗</span>
                            </div>
                        </div>

                        <div class="social-item">
                            <div class="social-left">
                            <img src="/assets/images/5968764.png" alt="Facebook">
                            <span>Facebook</span>
                            </div>
                            <div class="social-right">
                            <span>19.000</span>
                            <span class="arrow">↗</span>
                            </div>
                        </div>

                        <div class="social-item">
                            <div class="social-left">
                            <img src="/assets/images/2111463.png" alt="Instagram">
                            <span>Instagram</span>
                            </div>
                            <div class="social-right">
                            <span>11.000</span>
                            <span class="arrow">↗</span>
                            </div>
                        </div>

                        <div class="social-item">
                            <div class="social-left">
                            <img src="/assets/images/174857.png" alt="LinkedIn">
                            <span>LinkedIn</span>
                            </div>
                            <div class="social-right">
                            <span>7.800</span>
                            <span class="arrow">↗</span>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

<div class="container"> 
    <div class="box-information">
        <div class="information-wrapper">
            <section class="information-section">
                <div class="uppercase">
                    <h2>
                    <?php if(empty($title_content)) { ?>
                    Nghiền FCO - Chỉ số cầu thủ, cân lương, <br />
                    tính thuế, nâng cấp, tạo thẻ, team color FC Online
                    <?php } else { ?>
                        <?=$title_content?>
                    <?php } ?>
                    </h2>
                </div>
                <div class="information-section-content vertical-scrollbar">
                    <div class="information-section-content-scroll">
                        <?=$content?>
                    </div>
                    <div class="gradient-layer-bottom"></div>
                </div>
            </section>
        </div>
        <div class="information-wrapper slider desktop">
            <aside class="box-sidebar">
                <div class="sidebar">
                    <p class="f-title">Follow us</p>
                    <div class="social-box">
                        <div class="social-item">
                            <div class="social-left">
                            <img src="/assets/images/icon-twitter.png" alt="Twitter" class="icon">
                            <span>Twitter</span>
                            </div>
                            <div class="social-right">
                            <span>51.000</span>
                            <span class="arrow">↗</span>
                            </div>
                        </div>

                        <div class="social-item">
                            <div class="social-left">
                            <img src="/assets/images/5968764.png" alt="Facebook">
                            <span>Facebook</span>
                            </div>
                            <div class="social-right">
                            <span>19.000</span>
                            <span class="arrow">↗</span>
                            </div>
                        </div>

                        <div class="social-item">
                            <div class="social-left">
                            <img src="/assets/images/2111463.png" alt="Instagram">
                            <span>Instagram</span>
                            </div>
                            <div class="social-right">
                            <span>11.000</span>
                            <span class="arrow">↗</span>
                            </div>
                        </div>

                        <div class="social-item">
                            <div class="social-left">
                            <img src="/assets/images/174857.png" alt="LinkedIn">
                            <span>LinkedIn</span>
                            </div>
                            <div class="social-right">
                            <span>7.800</span>
                            <span class="arrow">↗</span>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>
<style>
.information-wrapper ol, 
.information-wrapper ul, 
.information-wrapper menu { 
    list-style: unset;
}
.mobile {
    display: none;
}
.information-section {
    width: 100%;
    border-radius: 0.46875rem;
    border: 1px solid #b1944c;
    padding: 20px;
    position: relative;
  }

  .information-section h2 {
      font-size: 25px;
      font-style: normal;
      font-weight: 900;
      line-height: 40px;
      /* 160% */
      text-transform: uppercase;
      color: #fff;
      margin-bottom: 20px;
      margin-top: 20px;
  }
  .uppercase {
     text-transform: uppercase;
  }
  .information-section-content {
      display: flex;
      width: 100%;
      height: 46.3rem;
      padding-bottom: 0.94rem;
      overflow: auto;
  }

  .information-section-content-scroll {
      height: max-content;
      width: 100%;
  }
  .information-wrapper.slider {
    height: 100%;
  }
  .sidebar { 
    height: auto;
  }
  .sidebar,
  .information-section {
    background: #090a0d;
  }
  .information-section-content-scroll p,
  .information-section-content-scroll li {
    color: #fff;
    font-size: 16px;
    font-style: normal;
    font-weight: 300;
    line-height: 1.6;
    text-align: justify;
    margin: 10px 0;
  }
  .information-section-content-scroll li {
    margin-left: 20px;
    margin-top: 5px;
  }
    .information-wrapper ::-webkit-scrollbar {
        width: 1px !important;
        height: 1px !important;
    }

    /* Phần nền của thanh scroll */
    ::-webkit-scrollbar-track {
        border-radius: 10px;
    }

    /* Thanh cuộn chính */
    .information-wrapper ::-webkit-scrollbar-thumb {
        border-radius: 10px;
    }

  .information-section-content-scroll h3,
  .information-section-content-scroll h4 {
      color: #b5974f;
      font-size: 20px;
      font-style: normal;
      font-weight: 700;
      line-height: normal;
      margin: 20px 0;
  }

  .information-section-content-scroll h4 { 
    font-size: 18px;
    font-weight: 600;
  }

  .information-section-content-scroll img {
      width: 100%;
      object-fit: cover;
  }

  .information-section .common-btn {
      position: absolute;
      top: 3.39rem;
      right: 4.79rem;
  }
.sidebar {
    border-radius: 0.46875rem;
    border: 1px solid #b1944c;
    position: relative;
    height: auto;
}
.information-wrapper { 
    background-color: #1a1c23;
    border-radius: 12px;
    padding: 10px;
    margin-top: 40px;
}
.box-information {
    display: flex;
    gap: 20px;
}
.social-box {
  background: #1b1b1e;
  border-radius: 14px;
  width: 400px;
  padding: 10px 0;
  overflow: hidden;
  border-top-left-radius: unset;
  border-top-right-radius: unset;
}

.social-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 20px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.social-item:last-child {
  border-bottom: none;
}

.social-left {
  display: flex;
  align-items: center;
  gap: 10px;
}

.social-left img {
  width: 22px;
  height: 22px;
  border-radius: 5px;
}

.social-right {
  display: flex;
  align-items: center;
  gap: 5px;
  font-weight: 500;
}
.social-right span {
    color: #bfbfcb;
    font-size: 15px;
}
.social-left span {
    color: #fff;
    font-size: 15px;
}
.arrow {
  font-size: 14px;
  color: #999;
}
.sidebar .f-title,
.sidebar h3 {
    font-size: 24px;
    font-weight: bold;
    color: rgba(255, 255, 255, 1);
    padding: 10px 20px;
  }

  .guide-item {
    display: flex;
    align-items: center;
    background: rgba(9, 10, 14, 1);
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 8px;
    transition: 0.3s;
    cursor: pointer;
  }

  .guide-item:hover {
    background: #1a1a1a;
  }

  .guide-item img {
    width: 70px;
    height: 40px;
    border-radius: 6px;
    margin-right: 10px;
  }

  .guide-item span {
    font-size: 14px;
    color: #ddd;
  }
  @media (min-width: 1200px) and (max-width: 1400px) { 
    .information-section { 
        border-radius: 10px;
    }
    .information-section h2 { 
        font-size: 15px;
        line-height: 24px;
    }
    .sidebar { 
        width: 300px;
    }
    .guide-item span { 
        font-size: 12px;
    }
    .box-information {
        gap: 20px;
    }
    .social-box { 
        width: 100%;
    }
  }
  @media (min-width: 1200px) and (max-width: 1300px) {  
    .box-information { 
        padding: 0 40px;
    }
  }
  @media (min-width: 768px) and (max-width: 1200px) {   
    .social-box { 
        width: 100%;
    }
    .box-information { 
        display: grid;
        gap: 2%;
        grid-template-columns: 64% 30%;
        margin-left: 4%;
    }
    .information-wrapper.slider {
        height: 280px;
    }
    .social-item { 
        height: 47px;
    }
    .sidebar h3,
    .sidebar .f-title { 
        height: 50px;
    }
    .squad-builder-section { 
        height: 340px;
    }
    .information-section h2 { 
        font-size: 15px;
        line-height: 24px;
    }
    .guide-item span {
        font-size: 10px; 
    }
    .lottery-section { 
        height: 346px;
    }
    .lottery-container {
        width: 700px;
    }
    .lottery-container .lottery-title {
        font-size: 19px; 
    }
    .footer-right {
        grid-template-columns: repeat(4, 1fr);
    }
  }
  @media (max-width: 767px) {  
    .desktop {
        display: none;
    }
    .mobile {
        display: block;
        width: 100%;
    }
    .information-wrapper { 
        margin-left: 20px;
        margin-right: 20px;
    }
    .information-section, .sidebar {
        width: 100%;
    }
    .box-sidebar {
        width: 100%;
    }
    .social-box { 
        width: 100%;
    }
  }
  @media (max-width: 450px) {   
    .social-box { 
        width: 100%;
    }
    .information-section h2,
    .sidebar h3,
    .sidebar .f-title  {
        font-size: 14px;
        line-height: 20px;
    }
    .box-information {
        gap: 0px;
    }
    .information-section-content-scroll p, .information-section-content-scroll li { 
        font-size: 15px;
    }
  }
</style>