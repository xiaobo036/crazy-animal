<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="author" content="xiaobo036">
    <meta name="description" content="疯狂动物城宣传网">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Animals</title>
    <link rel="stylesheet" href="./plugins/styles/global.css">
    <script src="./plugins/jquery-3.6.0.min.js" type="text/javascript"></script>
</head>

<body id="background">
    <div class='container-fluid'>
        <div class="row">
            <div class="col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-4 offset-md-8 offset-lg-8 offset-xl-8">
                <div id="float-box">
                    <ul class="tab-navbar d-flex flex-row flex-nowrap justify-content-between">
                        <li class="navbar-item active" tabid='login'>
                            Login
                        </li>
                        <li class="navbar-item" tabid='register'>
                            Register
                        </li>
                    </ul>
                    <form id='login_form'>
                        <h4 id='in_login'>Welcome login crazy animals city！</h4>
                        <div class="mb-3">
                            <label class="input-label" id="account" for="account" class="form-label">Account:</label>
                            <input type="text" class="form-control" id="account" name="account" autocomplete="account" autofocus require placeholder="Please login your account">
                        </div>
                        <div id='user_not_exist' class='d-none text-warning'></div>
                        <div id='user_error' class='d-none text-danger'></div>
                        <div class="mb-3">
                            <label class="input-label" id="password" for="password" class="form-label">Password</label>
                            <input type="text" class="form-control" id="password" name="password" autocomplete="password" autofocus require placeholder="Please login your password">
                            <span class="iconfont icon-yanjing_yincang" id="eye"> <i class="fas fa-comment-alt"></i></span>
                        </div>
                        <button type='button' id='btn_login' class='btn btn-success btn-block'>
                            Login
                        </button>
                    </form>

                    <form id='register_form' class="d-none">
                        <h4 id='in_register'>You need to register your account !</h4>
                        <div class="mb-3">
                            <label class="input-label" id="user_name" for="user_name" class="form-label">User name:</label>
                            <input type="text" class="form-control" id="user_name" name="user_name" autofocus require placeholder="Please register your user name or eamil">
                        </div>
                        <div id='user_existed' class='d-none text-danger'></div>
                        <div id='register_success' class='d-none text-success'>You have register successful,please login now</div>
                        <div class="mb-3">
                            <label class="input-label" id="user_password" for="user_password" class="form-label">User password</label>
                            <input type="password" class="form-control" id="user_password" name="user_password" autofocus require placeholder="Please register your user name password">
                        </div>
                        <button type='button' id='btn_register' class='btn btn-danger btn-block'>
                            Register
                        </button>
                    </form>

                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12">
                <div id="h-footer">
                    <div id='copyright' class="text-white">
                        ©<?php echo Date('Y'); ?>, Design by xiaobo036 </br>
                        <?php echo 'xiaobo036 授权给 Crazy animals city' ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<style type="text/css">
    :root {
        --bsWhite: rgb(255, 255, 255, 255);
        --bsBrown: rgb(150, 75, 0)
    }

    * {
        margin: 0;
        padding: 0;
    }

    body,
    html {
        width: 100%;
        height: 100%;
    }

    #background {
        object-fit: cover;
        background: url('assets/homepage_1.jpg') no-repeat center center fixed;
        height: 100%;
        background-size: 100% 100%;
    }

    @keyframes bounce-down {
        25% {
            transform: rotate(15deg);
        }

        50%,
        75%,
        100% {
            transform: rotate(0deg)
        }
    }


    #background:hover {
        background-size: 105% 105%;
    }

    #in_login,
    #in_register {
        color: var(--bsWhite);
        text-align: center;
        letter-spacing: 2px;
        text-shadow: 0px 4px 10px #00a3ff;
    }

    .input-label {
        color: var(--bsWhite);
    }

    #float-box {
        min-height: 360px;
        background-color: var(--bsBrown);
        border-radius: 10px;
        padding: 40px;
        margin-top: 100px;
    }

    #float-box:hover {
        cursor: pointer;
        animation: bounce-down .2s linear;
    }

    .tab-navbar {
        list-style: none;
    }

    .active {
        border-bottom: 2px solid red;
    }

    .navbar-item {
        color: var(--bsWhite);
        font-size: 24px;
        text-shadow: 0px 0px 10px #00a3ff;
    }

    #h-footer {
        width: 100%;
        position: fixed;
        bottom: 10px;
        text-align: center;
    }
</style>

<script type="text/javascript">
    $(function() {
        // 设置AJAX的全局默认选项
        $.ajaxSetup({
            aysnc: true,
            contentType: 'application/x-www-form-urlencoded',
            headers: {
                "Authorization": "Bearer",
            },
            dataType: 'json',
            cache: false,
            // 出错时默认的处理函数
            error: function(error) {
                if (error.status === '401') {
                    alert("Your user information is expired，please login again")
                } else if (error.status === '501') {
                    alert("Request not found")
                } else if (error.status === '500') {
                    alert("Server api error")
                }
            }
        });

        let timer = 8000;
        // 设置页面刷新切换背景
        setInterval(() => {
            const temp_background = 'url(assets/homepage_' + Math.floor(Math.random() * 5 + 1) + '.jpg)';
            $("#background").css('background-image', temp_background);
        }, timer);

        $("#tab-navbar,.navbar-item").click(function() {
            $("#tab-navbar,.navbar-item").removeClass("active");
            $(this).addClass("active");

            if ($(this).attr("tabid") === "register") {
                $("#login_form").addClass("d-none")
                $("#login_form").removeClass("d-block");
                $("#register_form").addClass("d-block");
            } else if ($(this).attr("tabid") === "login") {
                $("#register_form").addClass("d-none")
                $("#register_form").removeClass("d-block");
                $("#login_form").addClass("d-block");
            }

        });


        // 点击按钮注册账号
        $('#btn_register').click(function(e) {
            // 阻止默认提交行为
            e.preventDefault();

            // 判断当前账号是否合法
            $("#register_form,#user_name").change(function(){
                console.log($("#register_form,#user_name").val());
            })




            const form_data = $('#register_form').serialize();
            $.post('./api/v1/register.php', form_data, function(json) {
                if (json.code === 401) {
                    $("#user_existed").removeClass("d-none").text(json.message)
                    setTimeout(() => {
                        $("#user_existed").addClass("d-none");
                        $("#register_form").get(0).reset()
                    }, 4000);
                }
                $("#register_success").removeClass("d-none");
                // 缓存jwt到缓存中
                localStorage.setItem('jwt', json.user_jwt);

            })

        })

        // 当输入完用户信息后检查用户是否注册
        $("#login_form #account").change(function() {
            const form_data = $('#login_form').serialize();
            $.post('./api/v1/check_user.php', form_data, function(json) {
                if (json.code === 401) {
                    $("#user_not_exist").removeClass("d-none").text(json.message)
                    setTimeout(() => {
                        $("#user_not_exist").addClass("d-none");
                        $("#login_form").get(0).reset()
                    }, 4000);
                }
            })

        })


        // 点击登录按钮
        $('#btn_login').click(function() {
            const form_data = $('#login_form').serialize();
            $.post('./api/v1/login.php', form_data, function(json) {
                if (json.code === 500) {
                    $("#user_error").removeClass("d-none").text(json.message)
                    setTimeout(() => {
                        $("#user_error").addClass("d-none");
                        $("#login_form").get(0).reset()
                    }, 4000);
                }

                console.log('login success');
            })

        })





    });
</script>