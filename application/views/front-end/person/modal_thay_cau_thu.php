<style>
    .player-heading{
  display: inline-flex;       /* giữ trên 1 hàng, vừa đủ rộng theo nội dung */
  align-items: center;        /* căn dọc ảnh và chữ */
  gap: 8px;                   /* khoảng cách giữa các phần tử */
  font-size: 18px;
  line-height: 1;             /* tránh nhảy dòng */
  white-space: nowrap;        /* KHÔNG xuống dòng */
  overflow: hidden;
  text-overflow: ellipsis;    /* ... nếu quá dài (cần width cố định hoặc trong container) */
  vertical-align: middle;
}

/* kích thước ảnh, border-radius nếu muốn */
.player-heading img{
  width: 28px;
  object-fit: cover;
  display: inline-block;
}
.modal .line {
    background: rgba(255, 215, 0, 0.3);
    height: 1px;
    margin-top: 15px;
    margin-bottom: 15px;
}
.modal-thay-cau-thu .player-list { 
    max-height: 200px;
    overflow: auto;
}
.box-du-bi .title,
.box-mua-khac .title {
    margin-top: 15px;
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 20px;
}
.modal-thay-cau-thu .badge img {
    width: 20px;
}
.modal-thay-cau-thu .badge {
    top: -8px;
    left: 0px;
    background: transparent;
    box-shadow: none;
    border: none;
}
.modal-thay-cau-thu strong.player-name {
    margin-left: 0px;
}
.modal-thay-cau-thu span.player-level {
    line-height: 14px;
}
</style>
<div class="modal-overlay modal-thay-cau-thu" id="thayCauThu">
  <div class="modal box-show-data">
  
  </div>
</div>
<script>
        // Đóng modal
    $('body').on('click', '.close-btn, #thayCauThu', function (e) {
        if (e.target !== this) return; // Chỉ đóng khi click ra ngoài hoặc nút X
        $('#thayCauThu').removeClass('show');
        $('#thayCauThu').fadeOut(200);
    });

    // ESC để đóng
    $(document).on('keyup', function (e) {
        if (e.key === "Escape") {
            $('#thayCauThu').removeClass('show');
            $('#thayCauThu').fadeOut(200);
        }
    });
    function changePerson(boxId, person_id) {
        var person_ids = [];
        cardId = boxId
        if(boxId > 11) {
            const playerThumbs = document.querySelectorAll('.show-list-person .p-card .player-thumb');
            const groupedData = [];

            playerThumbs.forEach(div => {
                const personId = parseInt(div.getAttribute('data-id'), 10); 
                if(personId) {
                    person_ids.push(personId)
                }
            })
        } else {
            const playerThumbs = document.querySelectorAll('.show-list-person-du-bi .p-card .player-thumb');
            const groupedData = [];

            playerThumbs.forEach(div => {
                const personId = parseInt(div.getAttribute('data-id'), 10); 
                if(personId) {
                    person_ids.push(personId)
                }
            })
        }
       
        var name = $(".card-"+boxId+' .player-thumb').attr('data-name')
        var data = new FormData();
        data.append("search_name", name);
        data.append("card_id", boxId);
        data.append("person_ids", person_ids);
        data.append("person_id", person_id); 
        data.append("is_list", true);
        $.ajax({
            url: '/api/ajax/listThayCauThu',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                $(".box-show-data").html(response)
                $('#thayCauThu').fadeIn(200, function () {
                    $(this).addClass('show');
                });
            }
        });
    }

    function thayCauThu(personId, cardId) {
        addPersonV2(personId, cardId)
    }

    function chuyenCauThu(personId, cardId) {
        var personId1 = $(".card-"+cardId).find('.player-thumb').attr('data-id')
        var cardId1 = $(".box-person-"+personId).attr('data-box-id') 
        addPersonV2(personId, cardId)
        addPersonV2(personId1, cardId1)
        $('#thayCauThu').removeClass('show');
        $('#thayCauThu').fadeOut(200);
    }

    function addPersonV2(personId, cardId) {
        var data = new FormData();
        var textP = $(".card-"+cardId).find('.fom-pos .name').text()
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
                var person = data.person
                if(person) {
                    genData(person, cardId)
                    $(".modal_thay_cau_thu").hide()
                    updateTotalPos()
                    updateClass()
                }
            },
            error: function(xhr) {
                alert('Thất bại');
            }
        });
    }
</script>
