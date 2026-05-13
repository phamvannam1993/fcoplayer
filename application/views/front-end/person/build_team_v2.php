<!DOCTYPE html>
<html lang="vi" class="html--full-height">
<head>
<?php $this->load->view("includes/head"); ?>
<link rel="stylesheet" href="/assets/css/main2.css?v=<?=time()?>">
<link rel="stylesheet" href="/assets/css/build_team.css?v=<?=time()?>">
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Georgian:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
</head>
<body class="video-ads-enabled">
      <div id="futgg-root-app">
         <div class="Toastify" role="alert" aria-live="polite" aria-atomic="true"></div>
      </div>
      <div class="flex-1">
         <?php $this->load->view("includes/header"); ?>
         <main class="global-content">
            <div class="container" role="complementary" aria-label="Container chính">            

            </div>
            <section id="js-squad-builder-app" data-is-current="True" data-game-slug="25" aria-label="Công cụ xây dựng đội hình">
               <div class="squad-builder">
                  <div class="squad-builder__layouts">
                  <section class="team-builder-top desktop" aria-label="Thống kê đội hình desktop">
                     <div class="foflex team-builder-stat-wrap" style="background: #171922;" role="region" aria-label="Bảng thống kê">
                        <div class="fpstatwrap attrgwrap d-flex align-content-stretch" role="list" aria-label="Chỉ số đội hình">
                           <div class="d-flex align-content-stretch">
                              <div class="flex-fill list speed" role="listitem">
                                 <strong>Tốc độ</strong><span class="value foattrcolor0" aria-live="polite">00</span>
                                 <div class="graphffadd foattrcolor0" style="height: 96%;" aria-hidden="true"></div>
                              </div>
                              <div class="flex-fill list shoot" role="listitem">
                                 <strong>Sút</strong><span class="value foattrcolor0" aria-live="polite">00</span>
                                 <div class="graphffadd foattrcolor0" style="height: 94%;" aria-hidden="true"></div>
                              </div>
                              <div class="flex-fill list pass" role="listitem">
                                 <strong>Chuyền</strong><span class="value foattrcolor0" aria-live="polite">00</span>
                                 <div class="graphffadd foattrcolor0" style="height: 95%;" aria-hidden="true"></div>
                              </div>
                              <div class="flex-fill list dribble" role="listitem">
                                 <strong>Rê bóng</strong><span class="value foattrcolor0" aria-live="polite">00</span>
                                 <div class="graphffadd foattrcolor0" style="height: 97%;" aria-hidden="true"></div>
                              </div>
                              <div class="flex-fill list defense" role="listitem">
                                 <strong>Phòng thủ</strong><span class="value foattrcolor0" aria-live="polite">00</span>
                                 <div class="graphffadd foattrcolor0" style="height: 87%;" aria-hidden="true"></div>
                              </div>
                              <div class="flex-fill list physical" role="listitem">
                                 <strong>Thể lực</strong><span class="value foattrcolor0" aria-live="polite">00</span>
                                 <div class="graphffadd foattrcolor0" style="height: 95%;" aria-hidden="true"></div>
                              </div>
                           </div>
                        </div>
                        <div class="centerwide fpstatwrap lineupwrap" role="region" aria-label="Lineup"></div>
                        <div class="posscorewrap fpstatwrap" role="status" aria-label="Position score"><span class="title">POSITIONSCORE</span><span class="fofontpos posscore" aria-live="polite"><strong class="">-</strong><strong class="">-</strong><strong class="">-</strong><strong class="">-</strong></span></div>
                        <div class="fpminmaxwrap fpstatwrap" role="status" aria-label="Tổng lương">
                           <span class="title">Lương</span>
                           <div class="foflex fofontpos">
                              <div class="fpcurrent salary" aria-live="polite"><strong class="">0</strong><strong class="">0</strong><strong class="">0</strong></div>
                              <div class="fpmax">275</div>
                           </div>
                        </div>
                     </div>
                  </section>
                  <section class="team-builder-top mobile" aria-label="Thống kê đội hình mobile">
                     <div class="foflex team-builder-stat-wrap" role="region" aria-label="Bảng thống kê">
                        <div class="fpstatwrap attrgwrap d-flex align-content-stretch">
                           <div class="d-flex align-content-stretch" role="list">
                              <div class="flex-fill list speed" role="listitem">
                                 <strong>Tốc độ</strong><span class="value" aria-live="polite">00</span>
                                 <div class="graphffadd" aria-hidden="true"></div>
                              </div>
                              <div class="flex-fill list shoot" role="listitem">
                                 <strong>Sút</strong><span class="value" aria-live="polite">00</span>
                                 <div class="graphffadd" aria-hidden="true"></div>
                              </div>
                              <div class="flex-fill list pass" role="listitem">
                                 <strong>Chuyền</strong><span class="value" aria-live="polite">00</span>
                                 <div class="graphffadd" aria-hidden="true"></div>
                              </div>
                              <div class="flex-fill list dribble" role="listitem">
                                 <strong>Rê bóng</strong><span class="value" aria-live="polite">00</span>
                                 <div class="graphffadd" aria-hidden="true"></div>
                              </div>
                              <div class="flex-fill list defense" role="listitem">
                                 <strong>Phòng thủ</strong><span class="value" aria-live="polite">00</span>
                                 <div class="graphffadd" aria-hidden="true"></div>
                              </div>
                              <div class="flex-fill list physical" role="listitem">
                                 <strong>Thể lực</strong><span class="value" aria-live="polite">00</span>
                                 <div class="graphffadd" aria-hidden="true"></div>
                              </div>
                           </div>
                        </div>
                        <div class="centerwide fpstatwrap lineupwrap"></div>
                        <div class="posscorewrap fpstatwrap" role="status" aria-label="Position score"><span class="title">POSITIONSCORE</span><span class="fofontpos posscore" aria-live="polite"><strong class="">0</strong><strong class="">0</strong><strong class="">0</strong><strong class="">0</strong></span></div>
                        <div class="fpminmaxwrap fpstatwrap" role="status" aria-label="Tổng lương">
                           <span class="title">Lương</span>
                           <div class="foflex fofontpos" aria-live="polite">
                              <div class="fpcurrent salary"><strong>0</strong><strong>0</strong><strong>0</strong></div>
                              <div class="fpmax">275</div>
                           </div>
                        </div>
                     </div>
                  </section>
                     <section class="squad-builder__field" aria-label="Sân bóng xây dựng đội hình">
                        <div class="squad-field" role="region" aria-label="Khu vực sân bóng">
                           <div class="squad-field__field" role="img" aria-label="Hình nền sân bóng"></div>
                           <div class="squad-field__positions" role="group" aria-label="Vị trí cầu thủ trên sân">
                              <div class="squad-field__positions-inner">
                                 <div class="squad-field__position" style="z-index: 100; left: 50%; top: 84%;" role="button" aria-label="Vị trí thủ môn" tabindex="0">
                                    <div class="squad-field__position-stand">
                                       <div class="squad-field__position-stand-name">
                                          <div class="squad-field__position-stand-pos" aria-label="Goalkeeper">GK</div>
                                          <div class="squad-field__position-stand-plus" aria-hidden="true"></div>
                                       </div>
                                    </div>
                                    <div class="squad-field__position-card">
                                       <div class="squad-field__position-card-filler" aria-hidden="true"></div>
                                       <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ">
                                          <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho thủ môn"></div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="squad-field__position" style="z-index: 99; left: 79%; top: 67%;" role="button" aria-label="Vị trí trung vệ phải" tabindex="0">
                                    <div class="squad-field__position-stand">
                                       <div class="squad-field__position-stand-name">
                                          <div class="squad-field__position-stand-pos" aria-label="Center Back">CB</div>
                                          <div class="squad-field__position-stand-plus" aria-hidden="true"></div>
                                       </div>
                                    </div>
                                    <div class="squad-field__position-card">
                                       <div class="squad-field__position-card-filler" aria-hidden="true"></div>
                                       <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ">
                                          <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho trung vệ"></div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="squad-field__position" style="z-index: 98; left: 50%; top: 61%;" role="button" aria-label="Vị trí trung vệ giữa" tabindex="0">
                                    <div class="squad-field__position-stand">
                                       <div class="squad-field__position-stand-name">
                                          <div class="squad-field__position-stand-pos" aria-label="Center Back">CB</div>
                                          <div class="squad-field__position-stand-plus" aria-hidden="true"></div>
                                       </div>
                                    </div>
                                    <div class="squad-field__position-card">
                                       <div class="squad-field__position-card-filler" aria-hidden="true"></div>
                                       <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ">
                                          <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho trung vệ"></div>
                                       </div>
                                       <div class="squad-field__position-card-focused" aria-hidden="true"></div>
                                    </div>
                                 </div>
                                 <div class="squad-field__position" style="z-index: 97; left: 21%; top: 67%;" role="button" aria-label="Vị trí trung vệ trái" tabindex="0">
                                    <div class="squad-field__position-stand">
                                       <div class="squad-field__position-stand-name">
                                          <div class="squad-field__position-stand-pos" aria-label="Center Back">CB</div>
                                          <div class="squad-field__position-stand-plus" aria-hidden="true"></div>
                                       </div>
                                    </div>
                                    <div class="squad-field__position-card">
                                       <div class="squad-field__position-card-filler" aria-hidden="true"></div>
                                       <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ">
                                          <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho trung vệ"></div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="squad-field__position" style="z-index: 96; left: 90%; top: 44%;" role="button" aria-label="Vị trí tiền vệ phải" tabindex="0">
                                    <div class="squad-field__position-stand">
                                       <div class="squad-field__position-stand-name">
                                          <div class="squad-field__position-stand-pos" aria-label="Right Midfielder">RM</div>
                                          <div class="squad-field__position-stand-plus" aria-hidden="true"></div>
                                       </div>
                                    </div>
                                    <div class="squad-field__position-card">
                                       <div class="squad-field__position-card-filler" aria-hidden="true"></div>
                                       <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ">
                                          <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho tiền vệ phải"></div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="squad-field__position" style="z-index: 95; left: 67.5%; top: 45%;" role="button" aria-label="Vị trí tiền vệ trung tâm phải" tabindex="0">
                                    <div class="squad-field__position-stand">
                                       <div class="squad-field__position-stand-name">
                                          <div class="squad-field__position-stand-pos" aria-label="Center Midfielder">CM</div>
                                          <div class="squad-field__position-stand-plus" aria-hidden="true"></div>
                                       </div>
                                    </div>
                                    <div class="squad-field__position-card">
                                       <div class="squad-field__position-card-filler" aria-hidden="true"></div>
                                       <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ">
                                          <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho tiền vệ trung tâm"></div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="squad-field__position" style="z-index: 94; left: 32.5%; top: 45%;" role="button" aria-label="Vị trí tiền vệ trung tâm trái" tabindex="0">
                                    <div class="squad-field__position-stand">
                                       <div class="squad-field__position-stand-name">
                                          <div class="squad-field__position-stand-pos" aria-label="Center Midfielder">CM</div>
                                          <div class="squad-field__position-stand-plus" aria-hidden="true"></div>
                                       </div>
                                    </div>
                                    <div class="squad-field__position-card">
                                       <div class="squad-field__position-card-filler" aria-hidden="true"></div>
                                       <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ">
                                          <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho tiền vệ trung tâm"></div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="squad-field__position" style="z-index: 93; left: 10%; top: 44%;" role="button" aria-label="Vị trí tiền vệ trái" tabindex="0">
                                    <div class="squad-field__position-stand">
                                       <div class="squad-field__position-stand-name">
                                          <div class="squad-field__position-stand-pos" aria-label="Left Midfielder">LM</div>
                                          <div class="squad-field__position-stand-plus" aria-hidden="true"></div>
                                       </div>
                                    </div>
                                    <div class="squad-field__position-card">
                                       <div class="squad-field__position-card-filler" aria-hidden="true"></div>
                                       <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ">
                                          <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho tiền vệ trái"></div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="squad-field__position" style="z-index: 92; left: 70.5%; top: 20.5%;" role="button" aria-label="Vị trí tiền vệ tấn công phải" tabindex="0">
                                    <div class="squad-field__position-stand">
                                       <div class="squad-field__position-stand-name">
                                          <div class="squad-field__position-stand-pos" aria-label="Center Attacking Midfielder">CAM</div>
                                          <div class="squad-field__position-stand-plus" aria-hidden="true"></div>
                                       </div>
                                    </div>
                                    <div class="squad-field__position-card">
                                       <div class="squad-field__position-card-filler" aria-hidden="true"></div>
                                       <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ">
                                          <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho tiền vệ tấn công"></div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="squad-field__position" style="z-index: 91; left: 29.5%; top: 20.5%;" role="button" aria-label="Vị trí tiền vệ tấn công trái" tabindex="0">
                                    <div class="squad-field__position-stand">
                                       <div class="squad-field__position-stand-name">
                                          <div class="squad-field__position-stand-pos" aria-label="Center Attacking Midfielder">CAM</div>
                                          <div class="squad-field__position-stand-plus" aria-hidden="true"></div>
                                       </div>
                                    </div>
                                    <div class="squad-field__position-card">
                                       <div class="squad-field__position-card-filler" aria-hidden="true"></div>
                                       <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ">
                                          <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho tiền vệ tấn công"></div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="squad-field__position" style="z-index: 90; left: 50%; top: 15%;" role="button" aria-label="Vị trí tiền đạo" tabindex="0">
                                    <div class="squad-field__position-stand">
                                       <div class="squad-field__position-stand-name">
                                          <div class="squad-field__position-stand-pos" aria-label="Striker">ST</div>
                                          <div class="squad-field__position-stand-plus" aria-hidden="true"></div>
                                       </div>
                                    </div>
                                    <div class="squad-field__position-card">
                                       <div class="squad-field__position-card-filler" aria-hidden="true"></div>
                                       <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ">
                                          <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho tiền đạo"></div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </section>
                        <section class="squad-collapsible-zone" aria-label="Khu vực ghế dự bị">
                           <div class="squad-collapsible-zone__label squad-collapsible-zone__label--align-left" role="heading" aria-level="2">
                              <div class="squad-collapsible-zone__label-above">
                                 <div class="squad-builder__total" role="status" aria-label="Tổng giá trị ghế dự bị">
                                    <div class="squad-builder__total-coin" aria-hidden="true"><span class="price-coin price-coin--size-md"></span></div>
                                    <div class="squad-builder__total-value" aria-live="polite">0</div>
                                 </div>
                              </div>
                              <div class="squad-collapsible-zone__label-text">Bench</div>
                           </div>
                           <div class="squad-collapsible-zone__content">
                              <div class="squad-collapsible-zone__content-scroll squad-collapsible-zone__content-scroll--start" aria-hidden="true"></div>
                              <div class="squad-collapsible-zone__positions" role="group" aria-label="Danh sách ghế dự bị">
                                 <div class="squad-collapsible-zone__positions-scroll themed-scrollbar">
                                    <div class="squad-collapsible-zone__positions-inner">
                                       <div class="squad-collapsible-zone__positions-spacer" aria-hidden="true"></div>
                                       <div class="squad-collapsible-zone__positions-list" role="list">
                                          <div class="squad-collapsible-zone__position" role="listitem">
                                             <div class="squad-collapsible-zone__position-card">
                                                <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ dự bị 1">
                                                   <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho cầu thủ dự bị"></div>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="squad-collapsible-zone__position" role="listitem">
                                             <div class="squad-collapsible-zone__position-card">
                                                <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ dự bị 2">
                                                   <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho cầu thủ dự bị"></div>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="squad-collapsible-zone__position" role="listitem">
                                             <div class="squad-collapsible-zone__position-card">
                                                <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ dự bị 3">
                                                   <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho cầu thủ dự bị"></div>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="squad-collapsible-zone__position" role="listitem">
                                             <div class="squad-collapsible-zone__position-card">
                                                <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ dự bị 4">
                                                   <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho cầu thủ dự bị"></div>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="squad-collapsible-zone__position" role="listitem">
                                             <div class="squad-collapsible-zone__position-card">
                                                <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ dự bị 5">
                                                   <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho cầu thủ dự bị"></div>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="squad-collapsible-zone__position" role="listitem">
                                             <div class="squad-collapsible-zone__position-card">
                                                <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ dự bị 6">
                                                   <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho cầu thủ dự bị"></div>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="squad-collapsible-zone__position" role="listitem">
                                             <div class="squad-collapsible-zone__position-card">
                                                <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ dự bị 7">
                                                   <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho cầu thủ dự bị"></div>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="squad-collapsible-zone__position" role="listitem">
                                             <div class="squad-collapsible-zone__position-card">
                                                <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ dự bị 8">
                                                   <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho cầu thủ dự bị"></div>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="squad-collapsible-zone__position" role="listitem">
                                             <div class="squad-collapsible-zone__position-card">
                                                <div class="squad-position-drop-zone" role="region" aria-label="Khu vực thả cầu thủ dự bị 9">
                                                   <div class="squad-empty-card squad-empty-card--is-interactive" aria-label="Ô trống cho cầu thủ dự bị"></div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="squad-collapsible-zone__positions-spacer" aria-hidden="true"></div>
                                    </div>
                                 </div>
                              </div>
                              <div class="squad-collapsible-zone__content-scroll squad-collapsible-zone__content-scroll--end" aria-hidden="true"></div>
                           </div>
                        </section>
                        <section class="squad-field-formation" aria-label="Chọn sơ đồ chiến thuật">
                           <div class="squad-field-formation__changer" role="group" aria-label="Thay đổi sơ đồ">
                              <button type="button" class="squad-field-formation__changer-action squad-field-formation__changer-action--prev" aria-label="Sơ đồ trước">
                                 <svg class="svg-icon svg-icon--size-sm" role="img" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                    <path fill="currentColor" d="M34.52 239.03L228.87 44.69c9.37-9.37 24.57-9.37 33.94 0l22.67 22.67c9.36 9.36 9.37 24.52.04 33.9L131.49 256l154.02 154.75c9.34 9.38 9.32 24.54-.04 33.9l-22.67 22.67c-9.37 9.37-24.57 9.37-33.94 0L34.52 272.97c-9.37-9.37-9.37-24.57 0-33.94z"></path>
                                 </svg>
                              </button>
                              <button type="button" class="squad-field-formation__changer-action squad-field-formation__changer-action--next" aria-label="Sơ đồ tiếp theo">
                                 <svg class="svg-icon svg-icon--size-sm" role="img" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                    <path fill="currentColor" d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"></path>
                                 </svg>
                              </button>
                           </div>
                           <div class="squad-field-formation__text squad-field-formation__text--is-interactive" role="status" aria-live="polite" aria-label="Sơ đồ hiện tại">3-4-2-1</div>
                        </section>
                        <footer class="squad-builder__field-footer">
                           <div class="squad-builder__field-footer-actions">
                              <button type="button" class="button button--size-sm" aria-label="Thêm tùy chọn">
                                 <svg class="svg-icon svg-icon--size-md" role="img" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path fill="currentColor" d="M120 256c0 30.9-25.1 56-56 56s-56-25.1-56-56s25.1-56 56-56s56 25.1 56 56zm160 0c0 30.9-25.1 56-56 56s-56-25.1-56-56s25.1-56 56-56s56 25.1 56 56zm104 56c-30.9 0-56-25.1-56-56s25.1-56 56-56s56 25.1 56 56s-25.1 56-56 56z"></path>
                                 </svg>
                              </button>
                           </div>
                        </footer>
                     </div>
                  </div>
                  <aside class="squad-builder__aside" role="complementary" aria-label="Bảng điều khiển bên">
                     <div class="squad-builder-aside">
                        <nav class="sub-nav" aria-label="Menu chính">
                           <ul class="sub-nav__list" role="tablist">
                              <li class="sub-nav__item" data-tab="1" role="presentation">
                                 <button type="button" class="sub-nav__link sub-nav__link--is-active" role="tab" aria-selected="true" aria-controls="squad-panel" id="squad-tab">Đội hình</button>
                              </li>
                              <li class="sub-nav__item search-tab" data-tab="2" role="presentation">
                                 <button type="button" class="sub-nav__link" role="tab" aria-selected="false" aria-controls="search-panel" id="search-tab">Tìm kiếm</button>
                              </li>
                           </ul>
                        </nav>
                        <div class="squad-builder-player" style="display:none" role="tabpanel" id="squad-panel" aria-labelledby="squad-tab">
                           <div class="squad-builder-player__ctas">
                              <button type="button" class="button button--size-sm" aria-label="Xóa cầu thủ">
                                 <svg class="svg-icon svg-icon--size-md" role="img" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path d="M10 12V17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M14 12V17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M4 7H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M6 10V18C6 19.6569 7.34315 21 9 21H15C16.6569 21 18 19.6569 18 18V10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                 </svg>
                              </button>
                           </div>
                           <div class="squad-builder-player__header">
                              <div class="squad-builder-player__card">
                                 <a href="#" target="_blank" aria-label="Xem chi tiết cầu thủ">
                                    <div class="fc-card-container group">
                                       <div class="fc-card w-full bg-cover relative aspect-[0.71527778] group -is-dynamic" style="color: rgb(245, 219, 155); --color: #f5db9b; --fill-color: #161a4f;">
                                          <img class="absolute w-full h-full top-0 left-0 object-cover" src="https://game-assets.fut.gg/2025/rarities-level-0-large/5.1670368670e53a8e11c1b888cdd242c843236c3ea04f36dc479a5288b736bd7f.png?quality=100&amp;width=500" alt=""><img class="absolute w-[64.32687%] top-[17.4%] transform -translate-x-1/2 group-[.-is-dynamic]:w-[98%] left-[50%] group-[.-is-dynamic]:top-[2%]" src="https://game-assets.fut.gg/2025/player-item/25-151233738.0624e6f4a87229c01d841ef363159511dd39fe502edf0475c46ddfd79e83d275.webp?quality=100&amp;width=500" alt="Vini Jr.">
                                          <div class="font-cruyff-bold leading-none text-[1em] absolute top-[67.6%] left-[50%] transform -translate-x-1/2 -translate-y-1/2 w-[75.2%] whitespace-nowrap overflow-hidden text-overflow-ellipsis text-center">Vini Jr.</div>
                                          <div class="absolute left-[21.8%] transform -translate-x-1/2 text-center top-[22.8%]">
                                             <div class="font-cruyff-condensed-numbers-bold text-[1.73em] leading-[0.91em]">97</div>
                                             <div class="font-cruyff-condensed-medium leading-none text-[0.83em] -mt-[0.07em]">LM</div>
                                          </div>
                                          <div class="flex flex-row absolute top-[71.6%] w-[68.8%] left-1/2 transform -translate-x-1/2 justify-between">
                                             <div class="relative">
                                                <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">PAC</div>
                                                <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em]">99</div>
                                             </div>
                                             <div class="relative">
                                                <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">SHO</div>
                                                <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em]">91</div>
                                             </div>
                                             <div class="relative">
                                                <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">PAS</div>
                                                <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em]">90</div>
                                             </div>
                                             <div class="relative">
                                                <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">DRI</div>
                                                <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em]">98</div>
                                             </div>
                                             <div class="relative">
                                                <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">DEF</div>
                                                <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em]">38</div>
                                             </div>
                                             <div class="relative">
                                                <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">PHY</div>
                                                <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em]">78</div>
                                             </div>
                                          </div>
                                          <div class="absolute flex justify-center items-center w-full gap-[0.4em] top-[81.8%]"><img src="https://game-assets.fut.gg/2025/nation/54.d9dc910e9f0757f8cb3980b65ec126b38c7ccd8eacbf33812b324fb0acb499c0.png?quality=100&amp;width=80" class="object-contain max-h-[1em] max-w-[1.2em]" alt="Nation"><img src="https://game-assets.fut.gg/2025/league/53.adf7c6700978e91b81c4fd4b4a82187dfea2d3074a907efa14caebfaffa461eb.png?quality=100&amp;width=80" class="object-contain max-h-[1em] max-w-[1.2em]" alt="League"><img src="https://game-assets.fut.gg/2025/club/243.669dc3315b0b0d72b35628d0168404d99e1f9af17f14fc19211f695a29b1d3b9.png?quality=100&amp;width=80" class="object-contain max-h-[1em] max-w-[1.2em]" alt="Club"></div>
                                          <div class="absolute right-[3.96%] transform -translate-y-1/2 z-2 w-[12%] text-center flex flex-col gap-[0.1em] top-[34.1%]">
                                             <div class="rounded-[0.35em] bg-[--fill-color] border-[0.09em] border-[--color] text-[--color] w-full whitespace-nowrap font-cruyff-condensed-medium text-[0.73em] flex justify-center leading-[1] pb-[0.04em] relative"><span class="">ST</span></div>
                                             <div class="rounded-[0.35em] bg-[--fill-color] border-[0.09em] border-[--color] text-[--color] w-full whitespace-nowrap font-cruyff-condensed-medium text-[0.73em] flex justify-center leading-[1] pb-[0.04em] relative"><span class="">LW</span></div>
                                          </div>
                                          <div class="absolute right-[3.96%] transform -translate-y-1/2 z-2 w-[12%] text-center flex flex-col gap-[0.1em] top-[63.7%]">
                                             <div class="rounded-[0.35em] bg-[--fill-color] border-[0.09em] border-[--color] text-[--color] w-full whitespace-nowrap font-cruyff-condensed-medium text-[0.73em] flex justify-center leading-[1] pb-[0.04em] relative">R</div>
                                             <div class="rounded-[0.35em] bg-[--fill-color] border-[0.09em] border-[--color] text-[--color] w-full whitespace-nowrap font-cruyff-condensed-medium text-[0.73em] flex justify-center leading-[1] pb-[0.04em] relative">
                                                <div class="flex flex-row gap-[0.5em] items-center justify-center"><span class="w-[0.6em] inline-block text-center">5</span><span class="text-[0.4em] mt-[0.1em] absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2">★</span><span class="w-[0.6em] inline-block text-center">4</span></div>
                                             </div>
                                          </div>
                                          <div class="absolute left-[9.8%] top-[57.2%] transform -translate-y-1/2 -translate-x-1/2 z-2 text-[0.9em] text-transparent">
                                             <div class="relative">
                                                <svg class="!w-[1.6em] !h-[1.6em] svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
                                                   <path d="M12.813,104.953L68.157,21.862H188.143l55.045,83.091L128,235.138Z" fill-opacity="1" stroke="#f5db9b" stroke-linejoin="round" stroke-width="8" fill="#161a4f"></path>
                                                </svg>
                                                <svg class="absolute top-1/2 left-1/2 transform -translate-y-[65%] -translate-x-1/2 max-w-[90%] max-h-[90%] bg-transparent !h-[0.8em] !w-[0.8em] svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 277.64 260.3">
                                                   <path d="M48.29,145.95c.47,9.55,.77,18.3,1.38,27.03,.26,3.74,1.41,6.8,6.05,7.89,5.57,1.31,10.84,3.84,16.35,5.46,1.61,.48,3.99,.26,5.35-.64,5.38-3.56,10.6-7.39,15.65-11.41,1.36-1.08,2.56-3.16,2.67-4.86,.46-6.97,.15-13.99,.74-20.93,.38-4.48-1.46-7.18-4.78-9.59-4.29-3.12-8.47-6.4-12.65-9.68-.74-.58-1.26-1.46-2.04-2.38,2.25-1.99,4.15-4.15,6.5-5.54,1.2-.71,3.53-.61,4.81,.1,2.59,1.44,5.11,3.25,7.12,5.42,5.19,5.62,10.99,6.24,17.78,3.35,4.23-1.8,8.64-3.19,13.04-4.53,3.23-.99,5.3-2.51,6.17-6.13,1.32-5.43,3.25-10.73,5.17-15.99,1.21-3.31,.48-5.8-1.63-8.56-3.92-5.13-7.51-10.53-10.98-15.98-.67-1.05-.76-3.15-.16-4.21,5.41-9.57,6.75-9.93,18.17-7.48,25.74,5.51,45,20.08,58.93,42.03,1.24,1.95,1.97,5.24,1.23,7.28-8.42,23.19-20.16,44.59-35.64,63.85-27.01,33.62-61.05,57.62-100.99,73.47-5.81,2.3-11.75,4.27-17.67,6.29-.79,.27-1.78-.08-3.11-.17,11.65-7.48,22.84-14.68,34.8-22.36-1.85-1.49-2.86-2.45-4-3.2-21.87-14.49-33.69-35.48-38.77-60.63-1.11-5.48-.64-11.27-1.19-16.89-.39-3.91,.96-6.3,4.68-7.64,2.41-.87,4.66-2.2,7.02-3.35Zm125.41-51.13c-7.34,2.49-13.94,4.52-20.35,7.05-1.81,.71-3.71,2.65-4.39,4.46-2.19,5.82-3.51,11.98-5.83,17.75-1.18,2.93-.74,4.9,.9,7.17,4.15,5.77,8.16,11.63,12.34,17.39,3.88,5.34,6.29,5.46,9.3-.21,5.72-10.75,10.53-22.01,16.56-32.57,4.36-7.63,2.59-12.8-3.98-17.43-1.67-1.18-3.2-2.54-4.54-3.61Zm-43.73,96.98c-8.54-2.96-15.33-4.92-21.78-7.68-4.04-1.73-6.95-1.28-10.22,1.43-4.45,3.69-9.29,6.9-13.81,10.51-1.14,.91-2.39,2.53-2.44,3.86-.24,7.14-.74,14.37,.21,21.39,.35,2.56,4.18,5.04,6.95,6.67,1.09,.64,3.93-.76,5.42-1.92,4.17-3.26,8.24-6.71,12.02-10.41,7.76-7.59,15.3-15.4,23.64-23.84Z" fill="#f5db9b"></path>
                                                   <path d="M8.39,33.88c1.36-1.73,2.03-2.78,2.89-3.65C20.53,20.87,29.75,11.47,39.18,2.29c1.31-1.27,3.74-1.94,5.66-1.95C99.01,.25,153.19,.59,207.35,0c9.72-.1,16.4,2.78,22.19,9.89,3.25,3.99,6.88,7.71,10.58,11.3,2.5,2.42,2.85,3.86,.18,6.82-4.4,4.87-9.22,6.46-15.73,6.43-71-.23-142-.16-213.01-.19-.65,0-1.29-.15-3.17-.37Z" fill="#f5db9b"></path>
                                                   <path d="M245.17,245.81c0-5.62,0-10.85,0-16.08,0-59.13,.13-118.26-.19-177.39-.04-6.45,2.13-10.64,6.62-14.54,1.97-1.71,3.22-1.73,4.98,.13,6.52,6.89,13.2,13.62,19.65,20.58,.96,1.04,1.37,2.95,1.37,4.46,.07,49.3,.07,98.61,0,147.91,0,1.51-.43,3.44-1.4,4.46-9.65,10.1-19.46,20.05-29.24,30.02-.2,.2-.63,.17-1.77,.45Z" fill="#f5db9b"></path>
                                                   <path d="M108.48,247.29c6.47-4.45,13.12-8.67,19.37-13.42,7.12-5.42,13.98-11.21,20.73-17.08,2.29-2,4.06-2.67,7.03-1.35,4.65,2.06,9.51,3.72,14.42,5.06,1.72,.47,4.38,.17,5.69-.9,9.55-7.8,16.57-17.66,21.26-28.99,.92-2.23,.5-6.53-1.06-8.04-8.36-8.06-7.22-15.23-1.04-24.39,5.56-8.23,8.63-18.12,12.84-27.26,.59-1.27,1.38-2.45,2.66-4.68,9.95,32.53,6.18,62.08-13.67,88.13-22.04,28.91-51.89,40.09-87.69,34.3-.17-.46-.34-.91-.52-1.37Z" fill="#f5db9b"></path>
                                                   <path d="M112.2,68.1C83.76,107.15,46.41,134.49,0,152.21c1.37-1.77,1.82-2.77,2.59-3.28,16.24-10.82,28.67-25.68,42.24-39.36,14.82-14.94,29.43-30.3,49.8-37.94,5.46-2.05,11.2-3.35,16.81-4.99,.26,.49,.52,.97,.77,1.46Z" fill="#f5db9b"></path>
                                                </svg>
                                             </div>
                                             <div class="relative">
                                                <svg class="!w-[1.6em] !h-[1.6em] svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
                                                   <path d="M12.813,104.953L68.157,21.862H188.143l55.045,83.091L128,235.138Z" fill-opacity="1" stroke="#f5db9b" stroke-linejoin="round" stroke-width="8" fill="#161a4f"></path>
                                                </svg>
                                                <svg class="absolute top-1/2 left-1/2 transform -translate-y-[65%] -translate-x-1/2 max-w-[90%] max-h-[90%] bg-transparent !h-[0.8em] !w-[0.8em] svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 344.32 360.56">
                                                   <path d="M126.54,54.15c15.61-18.56,30.19-35.89,45.54-54.15,14.94,17.76,29.73,35.34,45.37,53.93h-30.88c-.18,1.37-.41,2.3-.41,3.24,0,18.01-.08,36.01,.1,54.02,.04,4.43-1.21,6.27-5.95,7.18-13.44,2.57-26.72,5.95-40.07,9.01-11.23,2.58-22.44,5.29-33.72,7.67-3.32,.7-4.69,1.79-4.56,5.49,.37,10.73,.17,10.79,10.81,12.76,19.67,3.63,39.34,7.24,59.04,10.74,15.62,2.77,31.27,5.37,46.92,8.03,15.63,2.66,31.26,5.29,46.89,7.94,23.78,4.03,47.55,8.13,71.35,12.07,7.21,1.19,7.25,.99,7.25,8.19,0,5.67-.21,11.35,.08,17,.17,3.4-.82,5.01-4.24,5.93-15.59,4.17-31.11,8.63-46.67,12.94-13.5,3.73-27.01,7.39-40.52,11.09-20.95,5.73-41.89,11.5-62.86,17.18-2.81,.76-4.41,2.04-3.85,5.18,.14,.81,.13,1.68,.02,2.49-1.22,8.94,.89,15.14,9.75,20.36,10.1,5.95,14.3,16.73,14.48,28.91,.23,15.37-6.6,26.55-19.51,33.9-13.71,7.8-27.38,6.92-40.62-1.94-23.39-15.64-21.81-51.88,3.9-65.15,3.03-1.56,4.29-3.18,4.2-6.81-.31-12.66-.26-25.34,.02-38.01,.04-1.72,1.9-4.58,3.38-4.93,23.73-5.6,47.55-10.87,71.33-16.24,3.01-.68,5.97-1.54,8.84-2.29v-15.23c-15.54-2.8-30.8-5.62-46.09-8.3-15.8-2.77-31.63-5.38-47.43-8.1-15.45-2.65-30.88-5.41-46.34-8.02-18.25-3.08-36.51-6.06-54.77-9.08-14.34-2.37-28.68-4.75-43.04-7.04-2.94-.47-4.34-1.66-4.24-4.87,.21-6.83,.4-13.69-.02-20.5-.24-3.91,1.34-5.16,4.69-6.06,17.65-4.74,35.25-9.63,52.87-14.49,21.12-5.83,42.22-11.71,63.34-17.5,10.8-2.96,21.63-5.79,32.46-8.62,3.4-.89,5.17-2.39,5.02-6.51-.38-10.27-.13-20.57-.13-31.41h-31.74Zm45.65,280.51c6.58,.04,12.83-6.05,12.88-12.54,.04-6.3-6.46-12.91-12.72-12.91-6.88,0-13.13,6.18-13.07,12.92,.07,6.49,6.25,12.49,12.91,12.53Z" fill="#f5db9b"></path>
                                                   <path d="M57.34,211.06c5,5.37,11.01,11.56,16.68,18.05,2.25,2.57,3.65,2.6,5.93,.2,4.82-5.07,10.18-9.65,14.73-14.94,3.18-3.69,5.19-3.56,8.1,.04,2.29,2.83,5.07,5.29,7.79,7.75,2.27,2.06,2.14,3.66-.04,5.77-6.21,6.01-12.25,12.2-18.61,18.58,6.15,6.15,12.03,12.2,18.12,18.04,2.6,2.49,3,4.44,.14,6.96-2.62,2.31-5.21,4.73-7.36,7.47-3.19,4.06-5.51,3.1-8.54-.29-4.54-5.09-9.63-9.69-14.3-14.68-2.23-2.37-3.84-2.44-6.13-.05-5.98,6.23-12.16,12.26-18.67,18.79-4.41-4.44-8.73-8.54-12.63-13.01-.58-.66,.44-3.52,1.49-4.66,5.74-6.24,11.71-12.27,18.01-18.79-6.88-6.5-14.07-13.29-21.43-20.25,5.75-5.15,10.53-9.43,16.73-14.98Z" fill="#f5db9b"></path>
                                                   <path d="M249.39,73.3c7.42,8.42,13.88,15.75,20.67,23.46,8.51-8.02,15.7-14.8,23.61-22.25,4.42,4.99,8.7,9.82,13.16,14.86-6.7,6.55-13.89,13.58-21.89,21.39,7.92,7.77,15.02,14.72,21.52,21.1-4.34,4.7-8.69,9.42-13.47,14.59-6.9-7.32-13.71-14.55-20.77-22.04-7.76,8.02-14.67,15.15-22.15,22.88-4.92-4.88-9.25-8.92-13.17-13.33-.64-.72-.01-3.55,.93-4.52,4.86-5,9.9-9.85,15.11-14.47,3.19-2.83,4.22-4.93,.4-8.26-5.01-4.37-9.24-9.64-14.28-13.95-3.8-3.24-3.17-5.23,.14-8.21,3.32-2.99,6.06-6.62,10.18-11.22Z" fill="#f5db9b"></path>
                                                </svg>
                                             </div>
                                             <div class="relative">
                                                <svg class="!w-[1.6em] !h-[1.6em] svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
                                                   <path d="M12.813,104.953L68.157,21.862H188.143l55.045,83.091L128,235.138Z" fill-opacity="1" stroke="#f5db9b" stroke-linejoin="round" stroke-width="8" fill="#161a4f"></path>
                                                </svg>
                                                <svg class="absolute top-1/2 left-1/2 transform -translate-y-[65%] -translate-x-1/2 max-w-[90%] max-h-[90%] bg-transparent !h-[0.8em] !w-[0.8em] svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 259.98 386.12">
                                                   <path d="M129.11,0c13.72,17.09,25.6,33.83,32.99,53.34,4.02,10.61,8.45,21.12,11.49,32.01,2.4,8.6,3.38,17.67,4.27,26.6,4.89,49.16,.89,98.46,2.03,147.69,.05,2.31-1.11,5.24-2.72,6.9-11,11.36-22.27,22.47-33.46,33.65-.71,.71-1.36,1.53-2.19,2.04-3.44,2.09-6.57,.39-6.59-3.64-.05-11.5-.02-23-.02-34.5,0-17.5-.14-35,.07-52.49,.05-4.05-1.76-4.79-5.1-4.79-3.5,0-4.88,1.11-4.86,5,.18,28.66,.11,57.33,.01,85.99,0,1.62-.89,4.6-1.43,4.62-2.11,.06-4.9-.14-6.27-1.46-11.95-11.59-23.69-23.4-35.36-35.27-1.12-1.14-1.89-3.16-1.89-4.77-.1-46.5-.24-92.99,.1-139.49,.05-7.26,2.41-14.49,3.63-21.75,.81-4.81,1.02-9.77,2.32-14.43,2.27-8.11,4.71-16.22,7.93-23.99,4.25-10.24,8.68-20.52,14.2-30.1,6.06-10.5,13.46-20.23,20.86-31.16Zm25.7,88.31c-.21-10.16-2.3-19.15-7.93-26.96-8.13-11.26-15.56-13.54-25.64-8.15-9.07,4.84-17.43,21.27-14.85,33.46,16.45-14.51,32.46-13.62,48.43,1.65Z" fill="#f5db9b"></path>
                                                   <path d="M38.73,217.6c-.91,4.54-2.01,9.05-2.7,13.62-1.47,9.76-2.5,19.58-4.15,29.31-1.59,9.36-3.86,18.6-5.58,27.93-1.01,5.47-1.48,11.04-2.33,16.55-.79,5.15-1.76,10.27-3.55,15.57-.18-1.58-.52-3.17-.52-4.75,0-9.5-.09-19.01,.18-28.51,.1-3.58-1.04-4.7-4.55-4.51-4.95,.27-9.92,.07-15.2,.07-.12-1.95-.29-3.39-.29-4.84-.02-16.84-.11-33.68,.11-50.52,.03-2.15,1.2-4.69,2.65-6.37,8.88-10.32,18.01-20.43,27.03-30.63,5.38-6.08,10.68-12.24,16.08-18.3,7.49-8.4,15.05-16.75,23.27-25.9,.43,2.01,.82,3,.82,3.99,.02,42.52-.04,85.03,.09,127.55,.01,3.98-1.11,5.26-5.08,5.08-6.65-.3-13.34-.29-20,0-3.92,.17-5.17-1.01-5.11-5.05,.25-18.34,.19-36.68,.18-55.02,0-1.8-.39-3.61-.6-5.41-.25,.05-.51,.1-.76,.15Z" fill="#f5db9b"></path>
                                                   <path d="M259.29,282.88c-4.89,0-9.72,.21-14.52-.07-3.64-.21-4.99,.77-4.84,4.69,.34,8.99,.19,18,.2,27,0,1.7-.21,3.39-1.38,5.1-5.82-34.21-11.64-68.41-17.47-102.62-.28-.06-.56-.12-.84-.17-.18,1.58-.52,3.15-.52,4.73,0,18.84-.03,37.68,.18,56.52,.04,3.68-.95,5.03-4.76,4.88-7.16-.27-14.33-.15-21.5-.04-2.71,.04-3.87-.79-3.87-3.7,.06-43.51,.04-87.03,.05-130.54,0-.3,.23-.6,.84-2.11,4.06,4.39,7.87,8.31,11.46,12.41,6.45,7.37,12.69,14.93,19.17,22.27,8.58,9.72,17.3,19.3,25.97,28.94,3.55,3.95,7.19,7.82,10.66,11.84,.89,1.03,1.79,2.48,1.8,3.75,.09,18.5,.02,37.01-.02,55.51,0,.3-.22,.6-.62,1.62Z" fill="#f5db9b"></path>
                                                   <path d="M181.21,312.75c-1.31,13.74-5.83,25.36-15.14,35.14-10.31,10.84-20.49,21.8-30.72,32.71-1.73,1.84-3.45,3.68-5.18,5.52-1.73-1.75-3.5-3.46-5.19-5.25-11.43-12.08-23.36-23.73-34.11-36.38-9.42-11.07-12.24-24.78-10.66-39.13,.49-4.43,2.5-8.71,3.99-13,.26-.74,1.33-1.56,2.09-1.63,.5-.04,1.29,1.11,1.66,1.87,2.95,5.97,4.82,12.83,8.95,17.8,9.34,11.23,19.85,21.47,29.75,32.24,2.65,2.88,4.55,2.34,6.93-.23,10.29-11.11,21.01-21.84,30.83-33.33,3.59-4.2,5.12-10.16,7.62-15.3,.46-.95,1.08-1.82,1.62-2.73,.83,.81,2.12,1.49,2.4,2.46,1.84,6.39,3.46,12.83,5.15,19.26Z" fill="#f5db9b"></path>
                                                </svg>
                                             </div>
                                          </div>
                                          <div class="text-[0.9em]">
                                             <div class="left-1/2 transform -translate-y-1/2 -translate-x-1/2 absolute top-[91%] group-[.fc-card-container]:top-[92%]">
                                                <div class="text-center text-[0.94em] font-din rounded-[0.45em] bg-darkest-gray border-[0.1em] text-white whitespace-nowrap leading-[1.2em] flex justify-center border-[--line-color] font-medium">
                                                   <span>
                                                      <div class="px-[0.3em] flex items-center justify-center text-[1.4em] py-[0.2em]"><span class="price-coin !mt-0 h-[0.8em] w-[0.8em] mr-[0.3em]"></span>9,070,000</div>
                                                   </span>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </a>
                              </div>
                           </div>
                           <div class="squad-builder-player__controls">
                              <div class="squad-builder-player__title">Change Position</div>
                              <div class="squad-builder-player__positions">
                                 <div class="squad-builder-player__position"><button class="button">LW</button></div>
                                 <div class="squad-builder-player__position"><button class="button button--primary">LM</button></div>
                                 <div class="squad-builder-player__position"><button class="button">ST</button></div>
                              </div>
                              <hr class="my-3">
                              <hr class="my-3">
                              <div class="squad-builder-player__title">Actions</div>
                              <div class="squad-builder-player__actions"><a href="#" class="button" target="_blank">Player Details</a><button class="button button--danger">Remove</button></div>
                           </div>
                        </div>
                        <div class="squad-builder-search" style="display:none">
                           <div class="inline-player-search">
                              <div class="inline-player-search__input">
                                 <div class="search-box__entry">
                                    <div class="search-box__entry-input">
                                       <input type="search" name="name" class="search-box__input search-box__input--theme-dark" placeholder="Nhập tên cầu thủ..." autocomplete="off" value="">
                                       <div class="search-box__entry-input-control"></div>
                                    </div>
                                 </div>
                                 <div class="inline-player-search__action"><button class="button button--orange-outline">Tìm kiếm</button></div>
                              </div>
                              <div class="inline-player-search__results themed-scrollbar">
                                 <div class="inline-player-search__results-grid">
                                 </div>
                              </div>
                           </div>
                        </div>
                        <section class="squad-builder-formation" aria-label="Chọn sơ đồ chiến thuật">
                           <div class="squad-builder-formation__title" role="heading" aria-level="2">Formation: <span class="text-white" aria-live="polite">5-2-1-2</span></div>
                           <div class="formation-chooser__formations" role="group" aria-label="Danh sách sơ đồ">
                              <div class="formation-chooser__formation"><button type="button" class="button btn-default-team" aria-label="Chọn sơ đồ 3-1-4-2">3-1-4-2</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 3-4-1-2">3-4-1-2</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 3-4-2-1">3-4-2-1</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 3-4-3">3-4-3</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 3-5-2">3-5-2</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-1-2-1-2">4-1-2-1-2</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-1-2-1-2 biến thể 2">4-1-2-1-2 (2)</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-1-3-2">4-1-3-2</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-1-4-1">4-1-4-1</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-2-1-3">4-2-1-3</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-2-2-2">4-2-2-2</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-2-3-1">4-2-3-1</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-2-3-1 biến thể 2">4-2-3-1 (2)</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-2-4">4-2-4</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-3-1-2">4-3-1-2</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-3-2-1">4-3-2-1</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-3-3">4-3-3</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-3-3 biến thể 2">4-3-3 (2)</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-3-3 biến thể 3">4-3-3 (3)</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-3-3 biến thể 4">4-3-3 (4)</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-4-1-1">4-4-1-1</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-4-2">4-4-2</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-4-2 biến thể 2">4-4-2 (2)</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-5-1">4-5-1</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 4-5-1 biến thể 2">4-5-1 (2)</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button button--primary" aria-label="Sơ đồ hiện tại: 5-2-1-2" aria-pressed="true">5-2-1-2</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 5-2-3">5-2-3</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 5-3-2">5-3-2</button></div>
                              <div class="formation-chooser__formation"><button type="button" class="button" aria-label="Chọn sơ đồ 5-4-1">5-4-1</button></div>
                           </div>
                        </section>
                     </div>
                  </div>
                  <!-- <div class="squad-builder__field-footer">
                     <div class="squad-builder__field-footer-actions">
                        <button class="button button--size-sm">
                           <svg class="svg-icon svg-icon--size-md" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                              <path fill="currentColor" d="M120 256c0 30.9-25.1 56-56 56s-56-25.1-56-56s25.1-56 56-56s56 25.1 56 56zm160 0c0 30.9-25.1 56-56 56s-56-25.1-56-56s25.1-56 56-56s56 25.1 56 56zm104 56c-30.9 0-56-25.1-56-56s25.1-56 56-56s56 25.1 56 56s-25.1 56-56 56z"></path>
                           </svg>
                        </button>
                     </div>
                  </div> -->
               </div>
               <div aria-hidden="true"></div>
                    <?php if ($seo['content'] != '') { ?>
                        <article class="content_page mainwidth">
                            <div class="box_content">
                                <h1 class="title_h1">
                                    <?= $seo['title'] ?>
                                </h1>
                                <div class="box_author">
                                    <div class="box_date">
                                        <p style="margin: 0 !important;" class="date_blog">
                                            <time datetime="<?= date('Y-m-d', strtotime($seo['updated_at'])) ?>"><?= replace_date(strtotime($seo['updated_at']))  ?></time>
                                        </p>
                                    </div>
                                </div>
                                <?= $seo['content'] ?>
                            </div>
                        </article>
                    <?php } ?>
            </section>
         </main>
      </div>
      <div id="clerk-components" aria-hidden="true"></div>
      <div class="app-modal mobile">
      <div class="ReactModal__Overlay ReactModal__Overlay--after-open app-modal__overlay squad-builder-mobile-modal__overlay">
         <div class="ReactModal__Content ReactModal__Content--after-open squad-builder-mobile-modal" tabindex="-1" role="dialog" aria-labelledby="mobile-modal-title" aria-modal="true">
            <div class="paper paper--scale-down">
               <div class="squad-builder-mobile-modal__close">
                  <button type="button" class="button button--size-sm" aria-label="Đóng modal">
                     <svg class="svg-icon svg-icon--size-sm" role="img" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 352 512">
                        <path fill="currentColor" d="M242.72 256l100.07-100.07c12.28-12.28 12.28-32.19 0-44.48l-22.24-22.24c-12.28-12.28-32.19-12.28-44.48 0L176 189.28 75.93 89.21c-12.28-12.28-32.19-12.28-44.48 0L9.21 111.45c-12.28 12.28-12.28 32.19 0 44.48L109.28 256 9.21 356.07c-12.28 12.28-12.28 32.19 0 44.48l22.24 22.24c12.28 12.28 32.2 12.28 44.48 0L176 322.72l100.07 100.07c12.28 12.28 32.2 12.28 44.48 0l22.24-22.24c12.28-12.28 12.28-32.19 0-44.48L242.72 256z"></path>
                     </svg>
                  </button>
               </div>
               <div class="squad-builder-aside">
                        <h2 id="mobile-modal-title" class="sr-only">Quản lý đội hình mobile</h2>
                        <nav class="sub-nav" aria-label="Menu mobile">
                           <ul class="sub-nav__list" role="tablist">
                              <li class="sub-nav__item" data-tab="1" role="presentation">
                                 <button type="button" class="sub-nav__link sub-nav__link--is-active" role="tab" aria-selected="true" aria-controls="mobile-squad-panel" id="mobile-squad-tab">Đội hình</button>
                              </li>
                              <li class="sub-nav__item search-tab" data-tab="2" role="presentation">
                                 <button type="button" class="sub-nav__link" role="tab" aria-selected="false" aria-controls="mobile-search-panel" id="mobile-search-tab">Tìm kiếm</button>
                              </li>
                           </ul>
                        </nav>
                        <div class="squad-builder-player" style="display:none">
                           <div class="squad-builder-player__ctas">
                              <button class="button button--size-sm">
                                 <svg class="svg-icon svg-icon--size-md" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path d="M10 12V17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M14 12V17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M4 7H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M6 10V18C6 19.6569 7.34315 21 9 21H15C16.6569 21 18 19.6569 18 18V10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                 </svg>
                              </button>
                           </div>
                           <div class="squad-builder-player__header">
                              <div class="squad-builder-player__card">
                            
                              </div>
                           </div>
                           <div class="squad-builder-player__controls">
                              <div class="squad-builder-player__title">Change Position</div>
                              <div class="squad-builder-player__positions">
                                 <div class="squad-builder-player__position"><button class="button">LW</button></div>
                                 <div class="squad-builder-player__position"><button class="button button--primary">LM</button></div>
                                 <div class="squad-builder-player__position"><button class="button">ST</button></div>
                              </div>
                              <hr class="my-3">
                              <hr class="my-3">
                              <div class="squad-builder-player__title">Actions</div>
                              <div class="squad-builder-player__actions"><a href="#" class="button" target="_blank">Player Details</a><button class="button button--danger">Remove</button></div>
                           </div>
                        </div>
                        <div class="squad-builder-search" style="display:none">
                           <div class="inline-player-search">
                              <div class="inline-player-search__input">
                                 <div class="search-box__entry">
                                    <div class="search-box__entry-input">
                                       <input type="search" name="name" class="search-box__input search-box__input--theme-dark" placeholder="Nhập tên cầu thủ..." autocomplete="off" value="">
                                       <div class="search-box__entry-input-control"></div>
                                    </div>
                                 </div>
                                 <div class="inline-player-search__action"><button class="button button--orange-outline">Tìm kiếm</button></div>
                              </div>
                              <div class="inline-player-search__results themed-scrollbar">
                                 <div class="inline-player-search__results-grid">
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="squad-builder-formation" style="display:none">
                           <div class="squad-builder-formation__title">Formation: <span class="text-white">5-2-1-2</span></div>
                           <div class="formation-chooser__formations">
                              <div class="formation-chooser__formation"><button class="button btn-default-team">3-1-4-2</button></div>
                              <div class="formation-chooser__formation"><button class="button">3-4-1-2</button></div>
                              <div class="formation-chooser__formation"><button class="button">3-4-2-1</button></div>
                              <div class="formation-chooser__formation"><button class="button">3-4-3</button></div>
                              <div class="formation-chooser__formation"><button class="button">3-5-2</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-1-2-1-2</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-1-2-1-2 (2)</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-1-3-2</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-1-4-1</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-2-1-3</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-2-2-2</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-2-3-1</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-2-3-1 (2)</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-2-4</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-3-1-2</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-3-2-1</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-3-3</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-3-3 (2)</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-3-3 (3)</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-3-3 (4)</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-4-1-1</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-4-2</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-4-2 (2)</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-5-1</button></div>
                              <div class="formation-chooser__formation"><button class="button">4-5-1 (2)</button></div>
                              <div class="formation-chooser__formation"><button class="button button--primary">5-2-1-2</button></div>
                              <div class="formation-chooser__formation"><button class="button">5-2-3</button></div>
                              <div class="formation-chooser__formation"><button class="button">5-3-2</button></div>
                              <div class="formation-chooser__formation"><button class="button">5-4-1</button></div>
                           </div>
                        </div>
                     </div>
            </div>
         </div>
      </div>
      </div>
      <div class="app-modal"></div>
      <div class="app-modal"></div>
   </body>
   <?php $this->load->view("includes/footer"); ?>
</html>
<script>
   var boxId = 0
   $(".formation-chooser__formation button").click(function() {
      $('.formation-chooser__formation button').removeClass('button--primary')
      $(this).addClass('button--primary')
      var url = "api/team/get-build-team"
      var data = new FormData();
      var name = $(this).text()
      $(".squad-builder-formation__title .text-white").text(name)
      $(".squad-field-formation__text--is-interactive").text(name)
      data.append("name", name);
      $.ajax({
         url: '/api/team/get-build-team',
         type: "POST",
         cache: false,
         contentType: false,
         processData: false,
         dataType: "json",
         data: data,
         success: function(response) { 
            var datas = response.data.datas
            var dataArr = JSON.parse(datas)
            var index = 0
            $(".squad-field__position").each(function() {
               var style = dataArr[index].style
               var position_name = dataArr[index].position_name
               $(this).attr('style', style)
               $(this).attr('id', "box-"+(index+1))
               $(this).find(".squad-field__position-stand-pos").text(position_name)
               index++
            })
            $(".squad-builder-mobile-modal__overlay").hide()
         }
      })
   })
   $(".btn-default-team").trigger("click")
   var page = 1
   var limit = 50
   var search = ""
   var position = ""
   $(".search-box__input--theme-dark").keyup(function() {
      $(".inline-player-search__action button").trigger('click')
   })
   $(".inline-player-search__action button").click(function() {
      search = $(".search-box__input--theme-dark").val()
      page = 1
      getSearch()
   })

   function activeTab() {
      $(".sub-nav__item span").removeClass("sub-nav__link--is-active");
      $(".search-tab").find("span").addClass("sub-nav__link--is-active")
      $(".squad-builder-formation").hide()
      $(".squad-builder-search").hide()
      $(".squad-builder-search").show()
   }
   function getSearch() {
      var data = new FormData();
      var personIds = []
      $(".squad-field__position").each(function() {
         personId = $(this).attr("data-person")
         if (typeof(personId) != "undefined") {
            personIds.push(personId)
         }
      })
      activeTab()
      data.append("q", search);
      data.append("type", "json");
      data.append("page", page);
      data.append("limit", limit);
      data.append("person_ids",  JSON.stringify(personIds));
      data.append("position", position);
      $(".inline-player-search__results-grid").html('<div style="margin-left: 70%;"><div class="loader"></div></div>')
      $.ajax({
         url: '/api/person/search',
         type: "POST",
         cache: false,
         contentType: false,
         processData: false,
         dataType: "json",
         data: data,
         success: function(response) {
            var data = response.data.persons
            var html = ''
            for(var i = 0; i < data.length; i++) {
               var person = data[i]
               var tournament = data[i].tournament
               var card = tournament ? tournament.card : ""
               if(!card) {
                  continue;
               }
               var general_stats = JSON.parse(person.general_stats)
               var PAC = general_stats[1443] ? general_stats[1443] + 3 : 0;
               var SHO = general_stats[1444] ? general_stats[1444] + 3 : 0;
               var PAS = general_stats[1445] ? general_stats[1445] + 3 : 0;
               var DRI = general_stats[1446] ? general_stats[1446] + 3 : 0;
               var DEF = general_stats[1447] ? general_stats[1447] + 3 : 0;
               var PHY = general_stats[1448] ? general_stats[1448] + 3 : 0;
               var position = person.position;
               var propertie = person.properties[0]; 
               var positionHtml = ''
               if(person.properties) {
                  for(var k = 0; k < person.properties.length; k++) {
                     positionHtml += `
                        <div class="rounded-[0.35em] bg-[--fill-color] border-[0.09em] border-[--color] text-[--color] w-full whitespace-nowrap font-cruyff-condensed-medium text-[0.73em] flex justify-center leading-[1] pb-[0.04em] relative">
                           <span class="">`+person.properties[k].name+`</span>
                        </div>
                     `
                  }
               }
               html += `
               <div class="inline-player-search__result" data-person="`+person.person_id+`" onclick="addPerson(`+person.person_id+`)">
                  <div class="cursor-pointer">
                     <div draggable="true" style="opacity: 1; cursor: move;">
                        <div class="fc-card-container group">
                           <div class="fc-card w-full bg-cover relative aspect-[0.71527778] group -is-dynamic" style="color: rgb(89, 77, 44); --color: #594d2c; --fill-color: #dbdbdb;">
                              <img class="absolute w-full h-full top-0 left-0 object-cover" src="`+tournament.card+`" alt="">
                              <img class="absolute w-[64.32687%] top-[17.4%] transform -translate-x-1/2 group-[.-is-dynamic]:w-[98%] left-[50%] group-[.-is-dynamic]:top-[2%] image-person" src="/assets/images/persons/`+person.person_id+`.png" alt="`+person.name+`">
                              <div class="font-cruyff-bold leading-none text-[1em] absolute top-[67.6%] left-[50%] transform -translate-x-1/2 -translate-y-1/2 w-[75.2%] whitespace-nowrap overflow-hidden text-overflow-ellipsis text-center">`+person.name+`</div>
                              <div class="absolute left-[21.8%] transform -translate-x-1/2 text-center top-[22.8%]">
                                 <div class="font-cruyff-condensed-numbers-bold text-[1.73em] leading-[0.91em]">`+(parseInt(position[propertie.slug]) + 3)+`</div>
                                 <div class="font-cruyff-condensed-medium leading-none text-[0.83em] -mt-[0.07em]">`+propertie.name+`</div>
                              </div>
                              <div class="flex flex-row absolute top-[71.6%] w-[68.8%] left-1/2 transform -translate-x-1/2 justify-between">
                                 <div class="relative">
                                    <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">PAC</div>
                                    <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em]">`+PAC+`</div>
                                 </div>
                                 <div class="relative">
                                    <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">SHO</div>
                                    <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em]">`+SHO+`</div>
                                 </div>
                                 <div class="relative">
                                    <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">PAS</div>
                                    <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em]">`+PAS+`</div>
                                 </div>
                                 <div class="relative">
                                    <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">DRI</div>
                                    <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em]">`+DRI+`</div>
                                 </div>
                                 <div class="relative">
                                    <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">DEF</div>
                                    <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em]">`+DEF+`</div>
                                 </div>
                                 <div class="relative">
                                    <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">PHY</div>
                                    <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em]">`+PHY+`</div>
                                 </div>
                              </div>
                              <div class="absolute flex justify-center items-center w-full gap-[0.4em] top-[81.8%]">
                                 <img src="/assets/images/country/`+person.nation_id+`.png" class="object-contain max-h-[1em] max-w-[1.2em]" alt="Nation">
                                 <img src="/assets/images/tournaments/`+person.class_id+`.png" class="object-contain max-h-[1em] max-w-[1.2em]" alt="Club">
                              </div>
                              <div class="absolute right-[3.96%] transform -translate-y-1/2 z-2 w-[12%] text-center flex flex-col gap-[0.1em] top-[34.1%]">
                                 `+positionHtml+`
                              </div>
                              <div class="absolute right-[3.96%] transform -translate-y-1/2 z-2 w-[12%] text-center flex flex-col gap-[0.1em] top-[63.7%]">
                                 <div class="rounded-[0.35em] bg-[--fill-color] border-[0.09em] border-[--color] text-[--color] w-full whitespace-nowrap font-cruyff-condensed-medium text-[0.73em] flex justify-center leading-[1] pb-[0.04em] relative">R-L</div>
                                 <div class="rounded-[0.35em] bg-[--fill-color] border-[0.09em] border-[--color] text-[--color] w-full whitespace-nowrap font-cruyff-condensed-medium text-[0.73em] flex justify-center leading-[1] pb-[0.04em] relative">
                                    <div class="flex flex-row gap-[0.5em] items-center justify-center"><span class="w-[0.6em] inline-block text-center">`+person.r_foot+`</span><span class="text-[0.4em] mt-[0.1em] absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2">★</span><span class="w-[0.6em] inline-block text-center">`+person.l_foot+`</span></div>
                                 </div>
                              </div>
                              <div class="text-[0.9em]">
                                 <div class="left-1/2 transform -translate-y-1/2 -translate-x-1/2 absolute top-[91%] group-[.fc-card-container]:top-[92%]">
                                    <div class="text-center text-[0.94em] font-din rounded-[0.45em] bg-darkest-gray border-[0.1em] text-white whitespace-nowrap leading-[1.2em] flex justify-center border-[--line-color] font-medium">
                                       <span>
                                          <div class="px-[0.3em] flex items-center justify-center text-[1.4em] py-[0.2em]"><span class="price-coin !mt-0 h-[0.8em] w-[0.8em] mr-[0.3em]"></span>`+person.pay+`</div>
                                       </span>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               `
            }
            $(".inline-player-search__results-grid").html(html)
            $(".squad-builder-search").show()
         },
         error: function(xhr) {
            
         }
      });
   }

   function addPerson(personId) {
        var data = new FormData();
        var textP = ""
        data.append("person_id", personId);
        $.ajax({
            url: '/api/person/search',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                var data = JSON.parse(response)
                var person = data.data
                if(person) {
                  var tournament = person.tournament
                  var general_stats = JSON.parse(person.person_info.general_stats)
                  var PAC = general_stats[1443] ? general_stats[1443] + 3 : 0;
                  var SHO = general_stats[1444] ? general_stats[1444] + 3 : 0;
                  var PAS = general_stats[1445] ? general_stats[1445] + 3 : 0;
                  var DRI = general_stats[1446] ? general_stats[1446] + 3 : 0;
                  var DEF = general_stats[1447] ? general_stats[1447] + 3 : 0;
                  var PHY = general_stats[1448] ? general_stats[1448] + 3 : 0;
                  var position = person.position;
                  var propertie = person.properties[0]; 
                  var positionHtml = ''
                  if(person.properties) {
                     for(var k = 0; k < person.properties.length; k++) {
                        positionHtml += `
                           <div class="rounded-[0.35em] bg-[--fill-color] border-[0.09em] border-[--color] text-[--color] w-full whitespace-nowrap font-cruyff-condensed-medium text-[0.73em] flex justify-center leading-[1] pb-[0.04em] relative">
                              <span class="">`+person.properties[k].name+`</span>
                           </div>
                        `
                     }
                  }
                    html = `
                     <div class="drag-item" draggable="true" style="opacity: 1;cursor: move;">
                     <div class="fc-card-container group">
                           <div class="fc-card w-full bg-cover relative aspect-[0.71527778] group -is-dynamic" style="color: rgb(89, 77, 44); --color: #594d2c; --fill-color: #dbdbdb;">
                              <img class="absolute w-full h-full top-0 left-0 object-cover image-card" src="`+tournament.card+`" alt="">
                              <img class="absolute w-[64.32687%] top-[17.4%] transform -translate-x-1/2 group-[.-is-dynamic]:w-[98%] left-[50%] group-[.-is-dynamic]:top-[2%] image-person" src="/assets/images/persons/`+person.person_id+`.png" alt="`+person.name+`">
                              <div class="font-cruyff-bold leading-none text-[1em] absolute top-[67.6%] left-[50%] transform -translate-x-1/2 -translate-y-1/2 w-[75.2%] whitespace-nowrap overflow-hidden text-overflow-ellipsis text-center">`+person.name+`</div>
                              <div class="absolute left-[21.8%] transform -translate-x-1/2 text-center top-[22.8%]">
                                 <div class="font-cruyff-condensed-numbers-bold text-[1.73em] leading-[0.91em] positionScrore">`+(parseInt(position[propertie.slug]) + 3)+`</div>
                                 <div class="font-cruyff-condensed-medium leading-none text-[0.83em] -mt-[0.07em]">`+propertie.name+`</div>
                              </div>
                              <div class="flex flex-row absolute top-[71.6%] w-[68.8%] left-1/2 transform -translate-x-1/2 justify-between">
                                 <div class="relative">
                                    <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">PAC</div>
                                    <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em] pac">`+PAC+`</div>
                                 </div>
                                 <div class="relative">
                                    <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">SHO</div>
                                    <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em] sho">`+SHO+`</div>
                                 </div>
                                 <div class="relative">
                                    <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">PAS</div>
                                    <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em] pas">`+PAS+`</div>
                                 </div>
                                 <div class="relative">
                                    <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">DRI</div>
                                    <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em] dri">`+DRI+`</div>
                                 </div>
                                 <div class="relative">
                                    <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">DEF</div>
                                    <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em] def">`+DEF+`</div>
                                 </div>
                                 <div class="relative">
                                    <div class="font-cruyff-condensed-medium text-[0.58em] leading-none mb-[0.2em] text-center">PHY</div>
                                    <div class="font-cruyff-condensed-numbers-medium leading-none text-center relative text-[0.92em] phy">`+PHY+`</div>
                                 </div>
                              </div>
                              <div class="absolute flex justify-center items-center w-full gap-[0.4em] top-[81.8%]">
                                 <img src="/assets/images/country/`+person.nation_id+`.png" class="object-contain max-h-[1em] max-w-[1.2em]" alt="Nation">
                                 <img src="/assets/images/tournaments/`+person.class_id+`.png" class="object-contain max-h-[1em] max-w-[1.2em]" alt="Club">
                              </div>
                              <div class="absolute right-[3.96%] transform -translate-y-1/2 z-2 w-[12%] text-center flex flex-col gap-[0.1em] top-[34.1%]">
                                 `+positionHtml+`
                              </div>
                              <div class="absolute right-[3.96%] transform -translate-y-1/2 z-2 w-[12%] text-center flex flex-col gap-[0.1em] top-[63.7%]">
                                 <div class="rounded-[0.35em] bg-[--fill-color] border-[0.09em] border-[--color] text-[--color] w-full whitespace-nowrap font-cruyff-condensed-medium text-[0.73em] flex justify-center leading-[1] pb-[0.04em] relative">R-L</div>
                                 <div class="rounded-[0.35em] bg-[--fill-color] border-[0.09em] border-[--color] text-[--color] w-full whitespace-nowrap font-cruyff-condensed-medium text-[0.73em] flex justify-center leading-[1] pb-[0.04em] relative">
                                    <div class="flex flex-row gap-[0.5em] items-center justify-center">
                                    <span class="w-[0.6em] inline-block text-center">`+person.r_foot+`</span>
                                    <span class="text-[0.4em] mt-[0.1em] absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2">★</span><span class="w-[0.6em] inline-block text-center">`+person.l_foot+`</span></div>
                                 </div>
                              </div>
                              <div class="text-[0.9em]">
                                 <div class="left-1/2 transform -translate-y-1/2 -translate-x-1/2 absolute top-[91%] group-[.fc-card-container]:top-[92%]">
                                    <div class="text-center text-[0.94em] font-din rounded-[0.45em] bg-darkest-gray border-[0.1em] text-white whitespace-nowrap leading-[1.2em] flex justify-center border-[--line-color] font-medium">
                                       <span>
                                          <div class="px-[0.3em] flex items-center justify-center text-[1.4em] py-[0.2em]"><span class="priceCoin !mt-0 h-[0.8em] w-[0.8em] mr-[0.3em]">`+person.pay+`</span></div>
                                       </span>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     `
                     $(".squad-field__position").each(function() {
                        var cardActive = $(this).find('.squad-field__position-card-focused').length
                        var cardEmpty = $(this).find('.squad-empty-card').length
                        if(cardActive > 0) {
                           $(this).attr("data-person", person.person_id)
                           $(this).find(".squad-position-drop-zone").html(html)
                           $(".squad-builder-mobile-modal__overlay").hide()
                           getSearch()
                        }
                     })
                     updateTotal()
                }
            },
            error: function(xhr) {
                alert('Thất bại');
            }
        });
    }
    $(".squad-field__position").click(function() {
      $(".squad-field__position").find('.squad-field__position-card-focused').remove()
      $(this).find('.squad-field__position-card').append('<div class="squad-field__position-card-focused"></div>')
      position = $(this).find(".squad-field__position-stand-pos").text()
      $(".search-box__input--theme-dark").focus()
      $(".squad-builder-formation").hide()
      $(".squad-builder-search").show()
      getSearch()
      $(".squad-builder-mobile-modal__overlay").show()
    })
    $(".sub-nav__item").click(function() {
      var tab = $(this).attr("data-tab")
      $(".sub-nav__item span").removeClass("sub-nav__link--is-active");
      $(this).find("span").addClass("sub-nav__link--is-active")
      $(".squad-builder-formation").hide()
      $(".squad-builder-search").hide()
      if(tab == 1) {
         $(".squad-builder-formation").show()
      } else {
         $(".squad-builder-search").show()
      }
    })
    document.addEventListener('click', function(event) { 
      if (event.target.closest(".squad-field__position") === null && event.target.closest(".inline-player-search") === null) {
         $(".squad-field__position").find('.squad-field__position-card-focused').remove()
      }
    })
    $(".squad-builder-mobile-modal__close").click(function() {
      $(".squad-builder-mobile-modal__overlay").hide()
    })
    $(".squad-builder__field-footer button").click(function() {
      $(".squad-builder-mobile-modal__overlay").show()
    })
    
    function updateTotal() {
      var total = 0;
      var pacTotal = 0
      var shoTotal = 0
      var pasTotal = 0
      var driTotal = 0
      var defTotal = 0
      var phyTotal = 0
      var positionScroreTotal = 0
      var priceCoinTotal = 0
      $(".drag-item").each(function() {
         var pac = $(this).find(".pac").text()
         var sho = $(this).find(".sho").text()
         var pas = $(this).find(".pas").text()
         var dri = $(this).find(".dri").text()
         var def = $(this).find(".def").text()
         var phy = $(this).find(".phy").text()
         var positionScrore = $(this).find(".positionScrore").text()
         var priceCoin = $(this).find(".priceCoin").text()
         pacTotal = pacTotal + parseInt(pac)
         shoTotal = shoTotal + parseInt(sho)
         pasTotal = pasTotal + parseInt(pas)
         driTotal = driTotal + parseInt(dri)
         defTotal = defTotal + parseInt(def)
         phyTotal = phyTotal + parseInt(phy)
         positionScroreTotal = positionScroreTotal + parseInt(positionScrore)
         priceCoinTotal = priceCoinTotal + parseInt(priceCoin)
         total = total + 1
      })
      var pacTB = total > 0 ?  Math.round(pacTotal/total) : 0
      var shoTB = total > 0 ?  Math.round(shoTotal/total) : 0
      var pasTB = total > 0 ?  Math.round(pasTotal/total) : 0
      var driTB = total > 0 ?  Math.round(driTotal/total) : 0
      var defTB = total > 0 ?  Math.round(defTotal/total) : 0
      var phyTB = total > 0 ?  Math.round(phyTotal/total) : 0
      $(".speed .value").text(pacTB)
      $(".shoot .value").text(shoTB)
      $(".pass .value").text(pasTB)
      $(".dribble .value").text(driTB)
      $(".defense .value").text(defTB)
      $(".physical .value").text(phyTB)
      $(".physical .value").text(phyTB)
      $(".posscore").text(positionScroreTotal)
      $(".salary").text(priceCoinTotal)
      if(priceCoinTotal > 275) {
         $(".salary").addClass("over")
      } else {
         $(".salary").removeClass("over")
      }
      updateColor()
    }

    function updateColor() {
      $(".align-content-stretch .list").each(function() {
         var value = $(this).find(".value").text()
         for(var i = 0; i < 12; i++) {
            $(this).find(".value").removeClass("foattrcolor"+i)
            $(this).find(".graphffadd").removeClass("foattrcolor"+i)
         }
         var color = getColorBy(value)
         $(this).find(".value").addClass(color)
         $(this).find(".graphffadd").addClass(color)
      })
    }

    function getColorBy(value) {
      var colors = colorNumber()
      for(var i = 0; i < colors.length; i++) {
         if(parseInt(value) >= colors[i].start && parseInt(value) < colors[i].end) {
            return colors[i].class
         }
      }
      return "foattrcolor0"
    }

    function colorNumber() {
      return [
         {
            "class":"foattrcolor0",
            "start":0,
            "end":60,
         },
         {
            "class":"foattrcolor1",
            "start":60,
            "end":70,
         },
         {
            "class":"foattrcolor2",
            "start":70,
            "end":80,
         },
         {
            "class":"foattrcolor3",
            "start":80,
            "end":90,
         },
         {
            "class":"foattrcolor4",
            "start":90,
            "end":100,
         },
         {
            "class":"foattrcolor5",
            "start":100,
            "end":110,
         },
         {
            "class":"foattrcolor6",
            "start":110,
            "end":120,
         },
         {
            "class":"foattrcolor7",
            "start":120,
            "end":130,
         },
         {
            "class":"foattrcolor8",
            "start":120,
            "end":130,
         },
         {
            "class":"foattrcolor9",
            "start":130,
            "end":140,
         },
         {
            "class":"foattrcolor10",
            "start":140,
            "end":150,
         },
         {
            "class":"foattrcolor10",
            "start":150,
            "end":160,
         },
         {
            "class":"fpcurrent over",
            "start":276,
            "end":1000,
         },
      ]
    }
</script>
<style>
#app, #the-layout {
  position: relative;
  z-index: 1;
}

.header {
  z-index: 99999999 !important;
}

.content_page {
      margin: auto;
      margin-top: 30px;
      color: #fff;
      border-radius: 4px;
      position: relative;
      cursor: pointer;
      margin-bottom: 16px;
      padding: 20px;
      border: 1px solid #2f3447;
      max-width: 800px;
   }

   .box_content h2,
   .box_content h2 span,
   .box_content h2 p {
      font-weight: 700 !IMPORTANT;
      font-size: 24px !important;
      line-height: 32px !important;
      color: #fff !important;
      text-align: left !important;
      margin: 12px 0 !important;
   }

   .box_content h3 span,
   .box_content h3 {
      font-size: 23px !important;
      line-height: 32px !important;
      font-weight: 600 !important;
      margin-bottom: 12px !important;
      color: #fff !important;
      text-align: left !important;
   }

   .box_content h4 span,
   .box_content h4 p,
   .box_content h4 {
      font-size: 18px !important;
      line-height: 30px !important;
      font-weight: 500 !important;
      margin-bottom: 12px !important;
      color: #fff !important;
      text-align: left !important;
   }

   .box_content h5,
   .box_content h6,
   .box_content h5 span,
   .box_content h6 span,
   .box_content h5 p,
   .box_content h6 p {
      font-weight: 500 !important;
      color: #fff !important;
      text-align: left !important;
   }

   .box_content th,
   .box_content td {
      border: none !important;
      border-bottom: 1px solid #000 !important;
      border-left: 1px solid #000 !important;
      text-align: center !important;
      padding: 10px;
   }

   .box_content table {
      width: 100% !important;
      border-spacing: 0px !important;
      border: 1px solid #000 !important;
      border-bottom: none !important;
      border-color: black !important;
   }

   .box_content th:first-child,
   .box_content td:first-child {
      border-left: none !important;
   }

   .box_content table p,
   .box_content table span {
      margin-bottom: 0 !important;
      font-size: 17px !important;
      line-height: 1.5 !important;
   }

   .box_content table th p {
      text-align: center !important;
      font-weight: 700;
   }

   .box_content a {
      font-weight: bold;
      font-size: 17px;
      color: #009cff;
   }

   .box_content p,
   .box_content span {
      margin-bottom: 10px !important;
      font-size: 16px !important;
      line-height: 1.5 !important;
      text-align: justify !important;
      white-space: unset !important;
      word-wrap: break-word;
   }

   .box_content a p,
   .box_content a span {
      color: unset !important;
   }

   .box_content ul {
      padding: 0 !important;
      padding-left: 30px !important;
      list-style: disc;
   }

   .box_content ul li {
      line-height: 1.5 !important;
      white-space: unset !important;
      margin: 0 0 10px 0 !important;
   }

   .box_content img {
      width: 100%;
      height: auto;
   }

   figcaption {
      font-size: 15px;
      text-align: center;
      font-style: italic;
      background: #ccc;
      line-height: 28px;
   }

   figure {
      margin: auto;
      width: 100%;
      margin-bottom: 10pt;
   }

   .title_h1 {
      line-height: 1.3;
      color: #fff;
      font-size: 26px;
      font-weight: 700;
      margin: 0;
      margin-bottom: 10pt;
   }

   .box_author {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 18px;
      flex-wrap: wrap;
   }

   .box_date {
      display: flex;
      align-items: center;
   }

   /* Screen reader only class for accessibility */
   .sr-only {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      white-space: nowrap;
      border-width: 0;
   }</style>