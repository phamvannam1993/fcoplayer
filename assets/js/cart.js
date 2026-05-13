var isSubmit = false;

function addCart(person_id) {
    if (isSubmit) {
        return;
    }
    isSubmit = true;
    var quantity = 1; // ✅ hoặc lấy từ input: $(this).closest('.product').find('.quantity-input').val()

    var url = '/cart/add';
    var data = new FormData();
    data.append("person_id", person_id);
    data.append("quantity", quantity);

    $.ajax({
        url: url,
        type: "POST",
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        data: data,
        success: function(response) {
            isSubmit = false;

            var res = response; // ✅ Đã là object, không cần JSON.parse

            if (res.success) {
                toastr.success('Thêm giỏ hàng thành công');
                $(".total-cart").text(res.total);
            } else {
                toastr.error(res.message);
            }
        },
        error: function() {
            isSubmit = false;
            // toastr.error('Có lỗi xảy ra khi thêm vào giỏ hàng.');
        }
    });
}

function redirect(url) {
    location.href = url
}

function getCart() { 
    var url = '/cart/get';
    var data = new FormData();
    $.ajax({
        url: url,
        type: "POST",
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        data: data,
        success: function(response) {
            var res = response; // ✅ Đã là object, không cần JSON.parse
            if (res.success) {
                $(".total-cart").text(res.total);
            } else {
                toastr.error(res.message);
            }
        },
        error: function() {
            isSubmit = false;
            // toastr.error('Có lỗi xảy ra khi thêm vào giỏ hàng.');
        }
    });
}
getCart()

$(document).ready(function () {
    // Hàm hỗ trợ định dạng số về 2 chữ số (01, 02, 03,...)
    function formatQuantity(value) {
        return (value < 10 ? '0' : '') + value;
    }

    // Hàm cập nhật UI (cả desktop và mobile)
    function updateQuantity(container, newQuantity) {
        newQuantity = Math.max(1, newQuantity); // Không nhỏ hơn 1

        // Cập nhật desktop
        container.find('.quantity-value').text(formatQuantity(newQuantity));

        // Cập nhật mobile
        container.find('.quantity-value-mobile').val(formatQuantity(newQuantity));
    }

    // Nút TĂNG – desktop
    $('body').on('click', '.quantity-btn-plus', function () {
        var container = $(this).closest('.quantity-cart');
        var current = parseInt(container.find('.quantity-value').text()) || 1;
        updateQuantity(container, current + 1);
    });

    $('body').on('click', '.remove-item', function () {
        var person_id = $(this).attr('data-id')
        var url = '/cart/delete';
        var data = new FormData();
        data.append("person_id", person_id);

        $.ajax({
            url: url,
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            data: data,
            success: function(response) {
                isSubmit = false;
    
                var res = response; // ✅ Đã là object, không cần JSON.parse

                if (res.success) {
                    toastr.success('Xóa giỏ hàng thành công');
                    setTimeout(function() {
                        location.reload();
                      }, 3000); 
                } else {
                    toastr.error(res.message);
                }
            },
            error: function() {
                isSubmit = false;
                // toastr.error('Có lỗi xảy ra khi thêm vào giỏ hàng.');
            }
        });
    });
    
    // Nút GIẢM – desktop
    $('body').on('click', '.quantity-btn-minus', function () {
        var container = $(this).closest('.quantity-cart');
        var current = parseInt(container.find('.quantity-value').text()) || 1;
        updateQuantity(container, current - 1);
    });

    // Nút TĂNG – mobile
    $('body').on('click', '.mobile-plus', function () {
        var container = $(this).closest('.quantity-cart');
        var current = parseInt(container.find('.quantity-value-mobile').val()) || 1;
        updateQuantity(container, current + 1);
    });

    // Nút GIẢM – mobile
    $('body').on('click', '.mobile-minus', function () {
        var container = $(this).closest('.quantity-cart');
        var current = parseInt(container.find('.quantity-value-mobile').val()) || 1;
        updateQuantity(container, current - 1);
    });

    // Nếu người dùng tự nhập vào input (mobile)
    $('body').on('input', '.quantity-value-mobile', function () {
        var val = parseInt($(this).val()) || 1;
        val = Math.max(1, val); // Tối thiểu là 1
        var container = $(this).closest('.quantity-cart');
        updateQuantity(container, val);
    });

    $("body").on("click", ".btn-add-cart, .btn-buy-now", function () {
        if (isSubmit) return;
        isSubmit = true;
    
        var container = $(this).closest('.quantity-cart');
        var person_id = $(this).attr('data-person-id'); // Bạn cần thêm data-person-id vào nút này nếu cần
        var quantity = parseInt(container.find('.quantity-value').text()) || 1;
        var type = $(this).attr('data-type')
        var url = '/cart/add';
        var data = new FormData();
        data.append("person_id", person_id);
        data.append("quantity", quantity);
    
        $.ajax({
            url: url,
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            data: data,
            success: function (response) {
                isSubmit = false;
                if (response.success) {
                    if(type == 1) {
                        location.href = '/gio-hang'
                    } else {
                        toastr.success('Thêm giỏ hàng thành công');
                    }
                    getCart()
                } else {
                    toastr.error(response.message);
                }
            },
            error: function () {
                isSubmit = false;
                toastr.error('Có lỗi xảy ra.');
            }
        });
    });   

    function isValidEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
      }
  
    function isValidPhone(phone) {
        var phoneNumber = phone.replace(/[+\-\s]/g, '');
        var checkIsNumber = /^[0-9]+$/.test(phoneNumber);
        if(checkIsNumber && phoneNumber.length > 9 && phoneNumber.length < 15) {
            return true;
        }
        return false;
    }
    $("#submit-info").click(function() {
        if(isSubmit) {
            return false;
        }
        var isSubmit = true
        var name = $("#name").val()
        var phone_number = $("#phone_number").val()
        var email = $("#email").val()
        if(!name) {
            toastr.error('Vui lòng nhập họ và tên');
            $("#name").focus()
            return false
        }
        if(!phone_number) {
            toastr.error('Vui lòng nhập số điện thoại');
            $("#phone_number").focus()
            return false
        }
        if(!isValidPhone(phone_number)) {
            toastr.error('Số điện thoại không hợp lệ');
            $("#phone_number").focus()
            return false
        }
        if(!email) {
            toastr.error('Vui lòng nhập email');
            $("#phone_number").focus()
            return false
        }
        if(!isValidEmail(email)) {
            toastr.error('Email không hợp lệ');
            $("#phone_number").focus()
            return false
        }
        if (!$('input[type="checkbox"]').prop('checked')) {
            toastr.error('Vui lòng đồng ý với điều khoản');
            return false
        }      
        var user_info = {
            name:name,
            email:email,
            phone_number:phone_number
        }  
        var url = '/cart/addUserInfo';
        var data = new FormData();
        data.append("user_info", JSON.stringify(user_info));
        $.ajax({
            url: url,
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            data: data,
            success: function (response) {
                isSubmit = false;
                if (response.success) {
                    toastr.success('Thêm thông tin thành công');
                    setTimeout(function() {
                        location.href = '/xac-nhan-thong-tin'
                      }, 2000); 
                } else {
                    toastr.error(response.message);
                }
            },
            error: function () {
                isSubmit = false;
                toastr.error('Có lỗi xảy ra.');
            }
        });
    })
   

});
