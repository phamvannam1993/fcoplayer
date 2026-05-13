<section class="player-list-section show-list-person" aria-label="Danh sách cầu thủ">
  <div class="player-list-card">
    <div class="player-table-wrap">
      <table class="player-table">
        <thead>
          <tr>
            <th scope="col">Vị trí</th>
            <th scope="col">Tên cầu thủ</th>
            <th scope="col">Lương</th>
            <th scope="col">OVR</th>
            <th scope="col">Chi tiết</th>
          </tr>
        </thead>

        <tbody>
          <?php if (!empty($persons)) { ?>
            <?php foreach ($persons as $person) { ?>
              <?php
                $redirectUrl = '/players/'.$person["slug"].'-mua-'.$person["tournament"]->slug;

                $position = json_decode($person['position'], true);
                if (!is_array($position)) {
                    $position = [];
                }

                $mainPositionName = '';
                $mainPositionValue = '';

                foreach ($position as $key => $value) {
                    $mainPositionName = strtoupper($key);
                    $mainPositionValue = $value + 3;
                    break;
                }

                $seasonName = isset($person["tournament"]->short_name)
                    ? $person["tournament"]->short_name
                    : '';

                $salary = isset($person["pay"]) ? $person["pay"] : 0;
                $ovr = isset($person["ovr"]) ? $person["ovr"] + 3 : 0;
              ?>

              <tr>
                <td>
                  <div class="position-cell">
                    <span class="position-bar"></span>
                    <span class="position-text">
                      <?= $mainPositionName ?>
                    </span>
                  </div>
                </td>

                <td>
                  <div class="player-cell">
                    <span class="season-badge season-badge--image">
                      <img 
                          src="https://cdn.fcoplayers.com/assets/images/tournaments/<?=$person['class_id']?>.png"
                          alt="Mùa thẻ <?= $seasonName ?>"
                          loading="lazy"
                        >
                      </span>

                    <span class="player-name">
                      <a href="<?= $redirectUrl ?>">
                        <?= $person['short_name'] ?>
                      </a>
                    </span>
                  </div>
                </td>
                <td>
                  <span class="salary-badge">
                    <?= $salary ?>
                  </span>
                </td>

                <td>
                  <span class="ovr-value">
                    <?= $ovr ?>
                  </span>
                </td>
                <td>
                  <div class="detail-cell">
                  <button 
                    type="button" 
                    class="icon-plus btn-add-compare" 
                    aria-label="Thêm vào so sánh"
                    data-id="<?= $person['id'] ?>"
                    data-name="<?= htmlspecialchars($person['short_name'], ENT_QUOTES, 'UTF-8') ?>"
                    data-image="https://cdn.fcoplayers.com/assets/images/persons/<?= $person['image_url'] ?>"
                    data-season="https://cdn.fcoplayers.com/assets/images/tournaments/<?= $person['class_id'] ?>.png"
                  ></button>

                    <a href="<?= $redirectUrl ?>" class="review-btn">
                      Xem Review
                    </a>
                  </div>
                </td>

               
              </tr>
            <?php } ?>
          <?php } else { ?>
            <tr>
              <td colspan="5" style="text-align:center;">
                Không tìm thấy cầu thủ phù hợp.
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php if (!empty($pagesToShow)) { ?>
  <nav class="pagination" aria-label="Phân trang">
    <button 
      type="button"
      class="page-btn nav-btn page-link" 
      aria-label="Previous"
      data-page="<?= ($page == 1) ? 0 : $page - 1 ?>"
      <?= ($page == 1) ? 'disabled' : '' ?>
    >
      ‹
    </button>

    <?php foreach ($pagesToShow as $p) { ?>
      <?php if ($p === '...') { ?>
        <span class="page-btn dots">...</span>
      <?php } else { ?>
        <button 
          type="button"
          class="page-btn page-link <?= ($p == $page) ? 'active' : '' ?>"
          data-page="<?= $p ?>"
        >
          <?= $p ?>
        </button>
      <?php } ?>
    <?php } ?>

    <button 
      type="button"
      class="page-btn nav-btn page-link" 
      aria-label="Next"
      data-page="<?= ($page == $totalPage) ? 0 : $page + 1 ?>"
      <?= ($page == $totalPage) ? 'disabled' : '' ?>
    >
      ›
    </button>
  </nav>
<?php } ?>