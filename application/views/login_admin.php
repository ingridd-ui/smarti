<!DOCTYPE html>
<!--[if IE 8]>			<html class="ie ie8"> <![endif]-->
<!--[if IE 9]>			<html class="ie ie9"> <![endif]-->
<!--[if gt IE 9]><!-->	
<html><!--<![endif]-->
    <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
    <head>
        <meta charset="utf-8" />
        <title>GESCO</title>
        <meta name="keywords" content="Koriss Service" />
        <meta name="author" content="Korgho Issa Koriss Service ">

        <!-- Set the viewport width to device width for mobile -->
        <meta name="viewport" content="width=device-width, initial-scale=1.0">    

        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery.js"></script> 

        <!-- Head SCRIPTS -->
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/modernizr.js"></script> 
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/mobile-detect.min.js"></script> 
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/mobile-detect-modernizr.js"></script> 

        <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!--[if lt IE 9]>
          <script type="text/javascript" src="<?php echo base_url(); ?>js/html5shiv.js"></script>
          <script type="text/javascript" src="<?php echo base_url(); ?>js/respond.min.js"></script>     
        <![endif]-->
        <!-- Bootstrap & FontAwesome & Entypo CSS -->
        <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/sys/favicon.ico">
        <link href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="<?php echo base_url(); ?>assets/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!--[if IE 7]><link type="text/css" rel="stylesheet" href="<?php echo base_url(); ?>css/font-awesome-ie7.min.css"><![endif]-->
        <link href="<?php echo base_url(); ?>assets/css/font-entypo.css" rel="stylesheet" type="text/css">    

        <link href="<?php echo base_url(); ?>assets/plugins/pnotify/css/jquery.pnotify.css" media="screen" rel="stylesheet" type="text/css"> 
        <!-- Theme CSS -->
        <link href="<?php echo base_url(); ?>assets/css/theme.css" rel="stylesheet" type="text/css">
        <!--[if IE]> <link href="<?php echo base_url(); ?>css/ie.css" rel="stylesheet" > <![endif]-->
        <link href="<?php echo base_url(); ?>assets/css/chrome.css" rel="stylesheet" type="text/chrome"> <!-- chrome only css -->    
        <!-- Custom CSS -->
        <link href="<?php echo base_url(); ?>assets/custom/custom.css" rel="stylesheet" type="text/css">
        <!-- Responsive CSS -->
        <link href="<?php echo base_url(); ?>assets/css/theme-responsive.min.css" rel="stylesheet" type="text/css"> 
        <!-- Fonts CSS -->
        <link href="<?php echo base_url(); ?>assets/css/fonts.css"  rel="stylesheet" type="text/css">

        <!-- Plugin CSS -->
        <link href="<?php echo base_url(); ?>assets/plugins/jquery-ui/jquery-ui.custom.min.css" rel="stylesheet" type="text/css">  


    </head>    

    <body id="pages" class="full-layout no-nav-left no-nav-right  nav-top-fixed background-login     responsive remove-navbar login-layout   clearfix" data-active="pages "  data-smooth-scrolling="1">     

        <div style="" id="_popup_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div id="_popup_contenair" class="modal-dialog modal-lg">
                <div id="_popupContent" class="modal-content">
                    <div style="display: none;" id="_popup_header" class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only"><?php echo $this->lang->line('close'); ?></span></button>
                        <h4 class="modal-title" id="myModalLabel">..</h4>
                    </div>
                    <div id="_popup_body" class="modal-body">
                        ...
                    </div>
                    <div style="display: none;" id="_popup_footer" class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('close'); ?></button>
                        <button type="button" class="btn btn-primary"><?php echo $this->lang->line('save'); ?></button>
                    </div>
                </div>
            </div>
        </div>
         <div style="" id="_popup_modal_selec_com" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only"><?php echo $this->lang->line('close'); ?></span></button>
                        <h4 class="modal-title"><?php echo $this->lang->line('authentification'); ?></h4>
                    </div>
                    <div id="_popup_body_select_comp" class="modal-body">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="login_select_comapany();" class="btn btn-primary"><?php echo $this->lang->line('continue'); ?></button>
                        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="vd_body">
            <div style="position: fixed; right: 30px; top: 20px;" class="vd_mega-menu-wrapper">
                <div class="vd_mega-menu pull-right">
                    <ul class="mega-ul">
                        <li id="top-menu-3"  class="one-icon mega-li"> 
                            <a href="javascript:" class="mega-link vd_bg-green" data-action="click-trigger">
                                <span class="mega-icon"><i class="fa fa-globe"></i></span> 
                                <span class="badge vd_bg-red"><?php echo $this->session->userdata("language"); ?></span>        
                            </a>
                            <div style="width: 200px;" class="vd_mega-menu-content  width-xs-3 width-sm-4  center-xs-3 left-sm" data-action="click-target">
                                <div  class="child-menu">  
                                    <div class="title"> 
                                        <?php echo $this->lang->line('language'); ?> 
                                        <div class="vd_panel-menu">
                                            <span onclick="ajaxview('<?php echo base_url(); ?>administration/sys_config')" class="menu">
                                                <i class="fa fa-cog"></i>
                                            </span>                                                            
                                        </div>
                                    </div>                 
                                    <div class="content-list">	
                                        <div  data-rel="scroll">	
                                            <ul  class="list-wrapper pd-lr-10">
                                                <li> 
                                                    <a href="<?php echo base_url(); ?>Session/adminLogin/fr"> 
                                                        <div class="menu-icon vd_yellow"><i class="fa fa-globe"></i></div> 
                                                        <div class="menu-text">Français</div> 
                                                    </a> 
                                                </li>
                                                <li> <a href="javascript:"> 
                                                        <div class="menu-icon vd_blue"><i class=" fa fa-globe"></i></div> 
                                                        <div class="menu-text forbiden">English</div> 
                                                    </a> 
                                                </li>  
                                            </ul>
                                        </div>                                                                     
                                    </div>                              
                                </div> <!-- child-menu -->                      
                            </div>   <!-- vd_mega-menu-content -->         
                        </li>  
                    </ul>
                </div>
            </div>
            <!-- Header Start -->

            <!-- Header Ends --> 
            <div class="content">
                <div class="container"> 
                    <!-- Middle Content Start -->
                    <div class="vd_content-wrapper">
                        <div class="vd_container">
                            <div class="vd_content clearfix">
                                <div class="vd_content-section clearfix">
                                    <div id="_ani_vd_login" class="vd_login-page">
                                        <div class="heading clearfix">
                                            <div id="_animate_logo" class="logo">
                                                <img alt="GESCO" src="<?php echo base_url(); ?>assets/img/sys/logo_color.png">
                                            </div>
                                        </div>
                                        <div class="panel widget">
                                            <div style="margin-top:0;" class="panel-body">
                                                <div style="background:#1fb7a6;" id="_animate_key" class="login-icon entypo-icon"> <i class="icon-key"></i> </div>

                                                <div id="_animate_form" class="form-group  mgbt-xs-20 ">
                                                    <div class="col-md-12">
                                                        <div class="label-wrapper sr-only">
                                                            <label class="control-label" for="email"><?php echo $this->lang->line('email'); ?></label>
                                                        </div>
                                                        <div class="vd_input-wrapper" id="email-input-wrapper"> <span class="menu-icon"> <i class="fa fa-envelope"></i> </span>
                                                            <input type="text" placeholder="Email/login" id="email" name="email" class="required" required>
                                                        </div>
                                                        <div class="label-wrapper">
                                                            <label class="control-label sr-only" for="password"><?php echo $this->lang->line('pwd'); ?></label>
                                                        </div>
                                                        <div style="margin-top: 5px;"class="vd_input-wrapper" id="password-input-wrapper" > <span class="menu-icon"> <i class="fa fa-lock"></i> </span>
                                                            <input  type="password" placeholder="Password" id="password" name="password" class="required" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="_animate_btn" class="form-group ">
                                                    <div class="col-md-12 text-center mgbt-xs-5">

                                                        <button style="margin-top: 5px;" class="btn vd_bg-green vd_white width-100" onclick="login()"><?php echo $this->lang->line('login'); ?></button>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="row">
                                                            <div class="col-xs-6">
                                                                <div class="vd_checkbox">
                                                                    <input type="checkbox" id="checkbox-1" value="1">
                                                                    <label for="checkbox-1"><?php echo $this->lang->line('rememberme'); ?></label>
                                                                </div>
                                                            </div>
                                                            <div class="col-xs-6 text-right">
                                                                <div class=""> <a onclick="forgetpwd()" href="javascript:"><?php echo $this->lang->line('forgotpwd'); ?></a> </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Panel Widget -->
                                    </div>
                                    <!-- vd_login-page --> 

                                </div>
                                <!-- .vd_content-section --> 

                            </div>
                            <!-- .vd_content --> 
                        </div>
                        <!-- .vd_container --> 
                    </div>
                    <!-- .vd_content-wrapper --> 

                    <!-- Middle Content End --> 

                </div>
                <!-- .container --> 
            </div>
            <!-- .content -->

            <!-- Footer Start -->
            <footer style="background:#1fb7a6;" class="footer-2"  id="footer">      
                <div class="vd_bottom ">
                    <div class="container">
                        <div class="row">
                            <div class=" col-xs-12">
                                <div class="copyright text-center">
                                    Copyright &copy;2017 Koriss Service. All Rights Reserved  | koriss.service@gmail.com
                                </div>
                            </div>
                        </div><!-- row -->
                    </div><!-- container -->
                </div>
            </footer>
            <!-- Footer END -->

        </div>

        <a id="back-top" href="#" data-action="backtop" class="vd_back-top visible"> <i class="fa  fa-angle-up"> </i> </a>

        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/bootstrap.min.js"></script> 
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/theme.js"></script>
       <script type="text/javascript" src="<?php echo base_url(); ?>assets/custom/lang/<?php echo $this->session->userdata('language'); ?>_lang.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/custom/custom.js"></script>

        <script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/breakpoints/breakpoints.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/jquery-ui/jquery-ui.custom.min.js"></script>

        <script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/pnotify/js/jquery.pnotify.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/pnotify/js/pnotify.buttons.js"></script>
        
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/blockUI/jquery.blockUI.js"></script>

        
        <link href="<?php echo base_url(); ?>assets/plugins/select2/select2.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/select2/select2.js"></script> 

        <!-- Specific Page Scripts Put Here -->
        <script type="text/javascript">
            
            setTimeout(function(){
                        $( "#_ani_vd_login" ).hide().show('highlight').removeClass("hide");;
                        
            },400);
          
            
            function forgetpwd() {
                ajaxpopupform("<?php echo base_url(); ?>user/forget_pwd", "", "", "medium");
            }
            
            $("#password").keypress(function (e) {
                if (e.which == 13) {
                    login();
                }
            });

            function login() {
                try{
                    if($.trim($("#email").val())=="" || $.trim($("#password").val())==""){
                       notify("<?php echo $this->lang->line('requiredfield'); ?>", null, "warning");
                       return 0;
                    }
                    wait("body");
                    $.ajax({
                        type: "POST",
                        data: {
                            email: $("#email").val(),
                            password: $("#password").val(),
                            typeLogin: "<?php echo md5("admin"); ?>"
                        },
                        url: "<?php echo base_url() ?>user/check_login",
                        success: function (data) {
                            unwait();
                            result = isjson(data);
                            if (result) {
                                switch($.trim(result.status)){
                                    case 'success':
                                        window.location = result.redirection;
                                        break;
                                    case 'group-desabled':
                                        notify("<?php echo $this->lang->line('login_group_desabled'); ?>", null, "warning");
                                        notify("<?php echo $this->lang->line('login_contact_admin'); ?>", null, "info");
                                        break;
                                    case 'user-desabled':
                                        notify("<?php echo $this->lang->line('login_user_desabled'); ?>", null, "warning");
                                        notify("<?php echo $this->lang->line('login_contact_admin'); ?>", null, "info");
                                        break;
                                    case 'pwd-login-invalid':
                                        notify("<?php echo $this->lang->line('pwd_login_invalid'); ?>", null, "error");
                                        break;
                                    case 'expired':
                                    case 'licenseFail':
                                    case 'invalidCompany_key':  
                                        popupform(result.view);
                                         $("#_popup_footer").addClass("hide");
                                        break; 
                                    case 'select_company':
                                       n = result.records.length;
                                        opt = '';
                                        for(i=0; i<n; i++){
                                            
                                            opt += '<option value ="'+ result.records[i].idInstitution +'">'+ result.records[i].nom +'</option>'
                                        }
                                        $("#_popup_body_select_comp").empty().append(
                                            '<div class="row">\
                                                <div class="col-md-12">\
                                                  <label class="control-label"><?php echo $this->lang->line('selectcompany'); ?></label>\
                                                  <div class="controls">\
                                                    <select placeholder="<?php echo $this->lang->line('selectcompany'); ?>" class="width-100" id="selectedCompany"><option></option>'+ opt +'</select>\
                                                  </div>\
                                                </div>\
                                              </div>'
                                        );
                                        
                                        $("#selectedCompany").select2({allowClear: true});
                                        $("#_popup_modal_selec_com").modal("show");
                                        clear_select2error();
                                       break;
                                    default:
                                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                                        notify("<?php echo $this->lang->line('login_contact_admin'); ?>", null, "info");

                                }
                            } else {
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                            }
                        }
                    });
                } catch (err) {
                    unwait();
                    notify(err, null, "error");
                }
            }
            
            function login_select_comapany() {
                try{
                    if($.trim($("#email").val())=="" || $.trim($("#password").val())==""){
                       notify("<?php echo $this->lang->line('passandloginrequired'); ?>", null, "warning");
                       closepopupform();
                       return 0;
                    }
                    if($("#selectedCompany").val() ==""){
                        notify("<?php echo $this->lang->line('pleaseselectcomp'); ?>", null, "warning");
                        return 0;
                    }
                    comp = $("#selectedCompany").val();
                    $("#_popup_modal_selec_com").modal("hide");
                    wait("body");
                    $.ajax({
                        type: "POST",
                        data: {
                            email: $("#email").val(),
                            password: $("#password").val(),
                            compagnie:comp
                        },
                        url: "<?php echo base_url() ?>user/checkLogin_select_company",
                        success: function (data) {
                            unwait();
                            result = isjson(data);
                            if (result) {
                                switch($.trim(result.status)){
                                    case 'success':
                                        window.location = result.redirection;
                                        break;
                                    case 'licenseFail':
                                    case 'invalidCompany_key':  
                                        popupform(result.view);
                                         $("#_popup_footer").addClass("hide");
                                        break;   
                                    case 'group-desabled':
                                        notify("<?php echo $this->lang->line('login_group_desabled'); ?>", null, "warning");
                                        notify("<?php echo $this->lang->line('login_contact_admin'); ?>", null, "info");
                                        break;
                                    case 'fail':
                                        notify("<?php echo $this->lang->line('failselectcompany'); ?>", null, "error");
                                        break;
                                    default:
                                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                                        notify("<?php echo $this->lang->line('login_contact_admin'); ?>", null, "info");

                                }
                            } else {
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                            }
                        }
                    });
                } catch (err) {
                    unwait();
                    notify(err, null, "error");
                }
            }
        </script>
        <style>
            .vd_content-section{
                background: url(<?php echo base_url(); ?>assets/img/sys/bg_body.png);
            }
            .login-layout .heading{
                margin:30px 0 20px;
            }
        </style>
    </body>
</html>