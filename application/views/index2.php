<div class="gen-data"></div>
<script src="/assets/js/jquery.min.js"></script>
<script>
    // $("label").each(function() {
    //     var id = $(this).find("input").val()
    //     var name = $(this).attr("title")
    //     var icon = $(this).find("img").attr("src")
    //     var data = {
    //         id:id,
    //         name:name,
    //         icon:icon
    //     }
    //     $.ajax({
    //         url: '/api/tournament/copy',
    //         type: 'POST',
    //         dataType: 'json',
    //         data: data
    //     }).done(function(ketqua) {
    //         console.log(ketqua)
    //     });
    // })

    //  $("option").each(function() {
    //     var id = $(this).attr("value")
    //     var name = $(this).text()
    //     var data = {
    //         id:id,
    //         name:name,
    //     }
    //     $.ajax({
    //         url: '/api/league/copy',
    //         type: 'POST',
    //         dataType: 'json',
    //         data: data
    //     }).done(function(ketqua) {
    //         console.log(ketqua)
    //     });
    // })
    getListPerson();
    async function getListPerson() {
        $.ajax({
            url: '/api/person/list',
            type: 'POST',
            dataType: 'json',
            data: {
                limit:5000,
                page:1
            }
        }).done(function(ketqua) {
            const data = ketqua.data
            for(var i = 0; i < data.length; i++) {
                if(data[i].person_id) {
                    updatePerson(data[i].person_id, data[i].class_id)
                }
            }
        });
    }

    function sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    async function updatePerson(id, class_id) {
        const urlHTML =  "/api/clone-person?person_id="+id;
        $.ajax({
            url: urlHTML,
            type: 'GET',
            dataType: 'html',
            data: {}
        }).done(function(ketqua) {
            // $(".gen-data").html(ketqua)
            // var birth = ""
            // var thumb = $(".p-thumb").attr("src")
            // var card_big = $(".rounded-circle.img-fluid.position-absolute.icon").attr("src")
            // $(".flex-fill.px-md-2 .d-flex.align-items-center.mb-2 b").each(function() {
            //     if(!birth) {
            //         birth = $(this).text()
            //     }
            // })
            // var birthArr = birth.split(".");
            // var clb_infos = []
            // var index = 0
            // var user_traits = []
            // $(".table.mb-2 tr").each(function() {
            //     if(index > 0) {
            //         var k = 0
            //         var year = ""
            //         var clb = ""
            //         var cho_muon = ""
            //         var img_url = ""
            //         $(this).find("td").each(function() {
            //             if(k == 0) {
            //                 year = $(this).text().trim();
            //             } else if(k == 1) {
            //                 var text = $(this).text();
            //                 if(text) {
            //                     clb = text.trim()
            //                 }
            //                 var img = $(this).find("img").attr("src");
            //                 if (typeof(img) != "undefined") {
            //                     img_url = img
            //                 }
            //             } else if(k== 2) {
            //                 cho_muon = $(this).text().trim();
            //             }
            //             k++
            //         })
            //         clb_infos.push({
            //             year:year,
            //             clb:clb,
            //             cho_muon:cho_muon,
            //             img_url:img_url
            //         })
            //     }
            //     index++
            // })
            // $(".gen-data").find(".d-inline-block img").each(function() {
            //     var name = $(this).attr("title");
            //     var icon = $(this).attr("src");
            //     var data = {
            //         person_id:id,
            //         name:name,
            //         icon:icon,
            //     }
            //     user_traits.push(data)
            // })
            
            // $.ajax({
            //     url: 'api/person/update-trait',
            //     type: 'POST',
            //     dataType: 'json',
            //     data: {
            //         thumb:thumb,
            //     }
            // }).done(function(ketqua) {
            //     console.log(ketqua)
            // });
            // var data = []  
            // $(".gen-data").find('.position').each(function() {
            //     data.push(
            //         {
            //             class:$(this).attr("class"),
            //             text:$(this).text()
            //         }
            //     )
            // })
           
        });
    }
    

    // $("option").each(function() {
    //     var id = $(this).attr("value")
    //     var name = $(this).text()
    //     var data = {
    //         id:id,
    //         name:name,
    //     }
    //     $.ajax({
    //         url: '/api/skill/copy',
    //         type: 'POST',
    //         dataType: 'json',
    //         data: data
    //     }).done(function(ketqua) {
    //         console.log(ketqua)
    //     });
    // })
    
</script>