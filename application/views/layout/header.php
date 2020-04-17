<?php header('Content-Type: text/html; chart-set=utf-8'); ?>
<!DOCTYPE html>
<!--[if IE 8]>			<html class="ie ie8"> <![endif]-->
<!--[if IE 9]>			<html class="ie ie9"> <![endif]-->
<!--[if gt IE 9]><!-->	
<?php
$this->lang->load("sys_layout", $this->session->userdata('language'));
?>
<html><!--<![endif]-->

    <!-- Specific Page Data -->

    <!-- End of Data -->

    <head>
        <meta charset="utf-8" />
        <title>GESCO</title>
        <meta name="keywords" content="Faso Kombii, Burkina faso, education, ouagadougou," />
        <meta name="author" content="Korgho Issa koriss">

        <!-- Set the viewport width to device width for mobile -->
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <!--[if IE 7]><link type="text/css" rel="stylesheet" href="css/font-awesome-ie7.min.css"><![endif]--> 
        <!--[if IE]> <link href="css/ie.css" rel="stylesheet" > <![endif]-->
       <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/sys/favicon.ico">
        
        <link href="<?php echo base_url(); ?>assets/css/core.min.css"  rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/pcore/core.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/pcore/core.lang.<?php echo $this->session->userdata('language'); ?>.min.js"></script>
        
        
        <link href="<?php echo base_url(); ?>assets/custom/custom.css" rel="stylesheet" type="text/css">
        <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!--[if lt IE 9]>
          <script type="text/javascript" src="js/html5shiv.js"></script>
          <script type="text/javascript" src="js/respond.min.js"></script>     
        <![endif]-->

        <script type="text/javascript">
            var base_url = "<?php echo base_url(); ?>";
        </script>
        
        <script src="<?php echo base_url(); ?>assets/plugins/amcharts/amcharts/amcharts.js" type="text/javascript"></script>      
        <script src="<?php echo base_url(); ?>assets/plugins/amcharts/amcharts/serial.js" type="text/javascript"></script>
        <script src="<?php echo base_url(); ?>assets/plugins/amcharts/amcharts/pie.js" type="text/javascript"></script>
        <script src="<?php echo base_url(); ?>assets/plugins/amcharts/amcharts/radar.js" type="text/javascript"></script>
        <script src="<?php echo base_url(); ?>assets/plugins/amcharts/amcharts/themes/light.js" type="text/javascript"></script>
        <script src="<?php echo base_url(); ?>assets/plugins/amcharts/amcharts/themes/patterns.js" type="text/javascript"></script>
        <script src="<?php echo base_url(); ?>assets/plugins/amcharts/amcharts/themes/chalk.js" type="text/javascript"></script>
        <script src="<?php echo base_url(); ?>assets/plugins/amcharts/ammap/ammap.js" type="text/javascript"></script>
        <script src="<?php echo base_url(); ?>assets/plugins/amcharts/ammap/maps/js/worldLow.js" type="text/javascript"></script>
        <script src="<?php echo base_url(); ?>assets/plugins/amcharts/amstockcharts/amstock.js" type="text/javascript"></script>
        
        <script src="<?php echo base_url(); ?>assets/plugins/echarts/echarts-all.js" type="text/javascript"></script>
        
        
    </head>    

    <body id="dashboard" class="<?php
    echo " " . $this->session->userdata('layout_display') . " ";
    echo " " . $this->session->flashdata('menu_display') . " ";
    ?>  nav-right-hide nav-right-start-hide  nav-top-fixed   responsive    clearfix" data-active="dashboard "  data-smooth-scrolling="1">     

        <div id="lock_screen_page" class="ks-lock-screen clearfix hide">
            <div class="bg_layer">

            </div>
            <div class="ks-lock-login-page">

                <div class="panel widget">
                    <div class="panel-body">
                        <div style="margin:20px 0 30px 0;" class="login-icon no-bd">
                            <img style="width:120px; height:120px; " class="img-circle" src="<?php echo base_url().'dbfiles/user_profile/'.$this->session->userdata("user_profile_pic"); ?>" alt="(-_-)" /> 
                        </div>
                        <form role="form" action="#" id="login-form" class="form-horizontal" novalidate="novalidate">
                            <div class="form-group  mgbt-xs-20">
                                <div class="col-md-12">
                                    <div class="label-wrapper">
                                        <label for="password" class="control-label sr-only"><?php echo $this->lang->line('email'); ?></label>
                                    </div>
                                    <div class="vd_input-wrapper"> <span class="menu-icon"> <i class="fa fa-envelope"></i> </span>
                                        <input type="text" required="" class="required" name="unlock_login" id="unlock_login" placeholder="<?php echo $this->lang->line('email'); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group  mgbt-xs-20">
                                <div class="col-md-12">
                                    <div class="label-wrapper">
                                        <label for="password" class="control-label sr-only"><?php echo $this->lang->line('pwd'); ?></label>
                                    </div>
                                    <div  class="vd_input-wrapper"> <span class="menu-icon"> <i class="fa fa-lock"></i> </span>
                                        <input type="password" required class="required" name="unlock_pwd" id="unlock_pwd" placeholder="<?php echo $this->lang->line('pwd'); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12 text-center mgbt-xs-5">
                                    <button id="login_unlock" type="button" onclick="unlock(this)" class="btn vd_bg-green vd_white width-100"><i class="fa fa-unlock append-icon"></i><?php echo $this->lang->line('relogin'); ?></button>
                                </div> 
                                <br/>
                                <hr style="margin:40px auto; width: 70%;"/>
                                <a href="<?php echo base_url() ?>logout"><?php echo $this->lang->line('logout'); ?><span class="menu-icon"><i class="fa fa-angle-double-right fa-fw"></i></span></a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    <koriss id="minimizer_content" data-number="0">

    </koriss>
    <div style="" id="_popup_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div id="_popup_contenair" class="modal-dialog modal-lg">
            <div id="_popupContent" class="modal-content">
                <div style="display: none;" id="_popup_header" class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">x</span></button>
                    <h4 class="modal-title" id="myModalLabel">...</h4>
                </div>
                <div id="_popup_body" class="modal-body">
                    ...
                </div>
                <div style="display: none;" id="_popup_footer" class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">...</button>
                    <button type="button" class="btn btn-primary">...</button>
                </div>
            </div>
        </div>
    </div>



    <div class="vd_body">
        <!-- Header Start -->
        <header class="header-1" id="header">
            <div class="vd_top-menu-wrapper">
                <div class="container ">
                    <div class="vd_top-nav vd_nav-width  ">
                        <div class="vd_panel-header">
                            <div class="logo">
                                <a  href="<?php echo base_url(); ?>home"><img alt="logo" src="<?php echo base_url(); ?>assets/img/sys/logo_white.png"></a>
                            </div>
                            <!-- logo -->
                            <div class="vd_panel-menu  hidden-sm hidden-xs" data-intro="<strong>Minimize Left Navigation</strong><br/>Toggle navigation size to medium or small size. You can set both button or one button only. See full option at documentation." data-step=1>
                                <span class="nav-medium-button menu" data-toggle="tooltip" data-placement="bottom" data-original-title="Medium Nav Toggle" data-action="left-small-middle-large">
                                    <i class="fa fa-bars"></i>
                                </span>

                                <span class="nav-small-button menu" data-toggle="tooltip" data-placement="bottom" data-original-title="Small Nav Toggle" data-action="full-to-middle-layout">
                                    <i class="fa fa-ellipsis-v"></i>
                                </span> 



                            </div>
                            <div class="vd_panel-menu left-pos visible-sm visible-xs">

                                <span class="menu" data-action="toggle-navbar-left">
                                    <i class="fa fa-ellipsis-v"></i>
                                </span>  


                            </div>
                            <div class="vd_panel-menu visible-sm visible-xs">
                                <span class="menu visible-xs" data-action="submenu">
                                    <i class="fa fa-bars"></i>
                                </span>        

                                <span class="menu visible-sm visible-xs" data-action="toggle-navbar-right">
                                    <i class="fa fa-comments"></i>
                                </span>                   

                            </div>                                     
                            <!-- vd_panel-menu -->
                        </div>
                        <!-- vd_panel-header -->

                    </div>    
                    <div class="vd_container">
                        <div class="row">
                            <div class="col-sm-5 col-xs-12">

                                <div class="vd_menu-search">
                                    <form id="search-box" method="post" action="#">
                                        <input readonly onkeypress="return searching_word(event, this)" type="text" id="search_content" name="search" class="vd_menu-search-text width-60 forbiden" placeholder="<?php echo $this->lang->line('layout_search'); ?>">
                                        <div class="vd_menu-search-category"> <span data-action="click-trigger"> <span class="separator"></span> <span class="text"><?php echo $this->lang->line('layout_option'); ?></span> <span class="icon"> <i class="fa fa-caret-down"></i></span> </span>
                                            <div class="vd_mega-menu-content width-xs-2 center-xs-2 right-sm" data-action="click-target">
                                                <div class="child-menu">
                                                    <div class="content-list content-menu content">
                                                        <ul class="list-wrapper">
                                                            <li>
                                                                <label>
                                                                    <input data-placeholder='<?php echo $this->lang->line('layout_search'); ?>' onclick="set_placeholder(this)"  checked name="search_option" type="radio"  value="userguide">
                                                                    <span><?php echo $this->lang->line('userguide'); ?></span></label>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <span onclick="execute_search(this)" class="vd_menu-search-submit"><i class="fa fa-search"></i> </span>
                                    </form>
                                </div>
                            </div>
                            <div class="col-sm-7 col-xs-12">
                                <div class="vd_mega-menu-wrapper">
                                    <div class="vd_mega-menu pull-right">
                                        <ul class="mega-ul">




                                            <li id="top-menu-3"  class="one-icon mega-li"> 
                                                <a href="javascript:" class="mega-link" data-action="click-trigger">
                                                    <span class="mega-icon"><i class="fa fa-bell"></i></span> 
                                                    <span class="badge vd_bg-green">0</span>        
                                                </a>
                                                <div class="vd_mega-menu-content  width-xs-3 width-sm-4  center-xs-3 left-sm" data-action="click-target">
                                                    <div class="child-menu">  
                                                        <div class="title"> 
                                                            <?php echo $this->lang->line('notification'); ?> 
                                                            <div class="vd_panel-menu">
                                                                <span data-original-title="Notification Setting" data-toggle="tooltip" data-placement="bottom" class="menu">
                                                                    <i class="fa fa-cog"></i>
                                                                </span>                   
                                            <!--                     <span class="text-menu" data-original-title="Settings" data-toggle="tooltip" data-placement="bottom">
                                                                    Settings
                                                                </span> -->                                                              
                                                            </div>
                                                        </div>                 
                                                        <div class="content-list">	
                                                            <div  data-rel="scroll">	
                                                                <ul  class="list-wrapper pd-lr-10">
                                                                </ul>
                                                            </div>
                                                            <div class="closing text-center" style="">
                                                                <a href="javascript:"><a href="javascript:"><?php echo $this->lang->line('seeall'); ?> <i class="fa fa-angle-double-right"></i></a>
                                                            </div>                                                                       
                                                        </div>                              
                                                    </div> <!-- child-menu -->                      
                                                </div>   <!-- vd_mega-menu-content -->         
                                            </li>  

                                            <li id="top-menu-2" class="one-icon mega-li"> 
                                                <a href="javascript:" class="mega-link" data-action="click-trigger">
                                                    <span class="mega-icon"><i class="fa fa-envelope"></i></span> 
                                                    <span class="badge vd_bg-green">0</span>        
                                                </a>
                                                <div class="vd_mega-menu-content width-xs-3 width-sm-4 width-md-5 width-lg-4 right-xs left-sm" data-action="click-target">
                                                    <div class="child-menu">  
                                                        <div class="title"> 
                                                            <?php echo $this->lang->line('inboxmsg'); ?>
                                                            <div class="vd_panel-menu">
                                                                <span data-original-title="Message Setting" data-toggle="tooltip" data-placement="bottom" class="menu">
                                                                    <i class="fa fa-cog"></i>
                                                                </span>                                                                              
                                                            </div>
                                                        </div>                 
                                                        <div class="content-list content-image">
                                                            <div  data-rel="scroll">	
                                                                <ul class="list-wrapper pd-lr-10">

                                                                </ul>
                                                            </div>
                                                            <div class="closing text-center" style="">
                                                                <a href="javascript:"><?php echo $this->lang->line('seeall'); ?><i class="fa fa-angle-double-right"></i></a>
                                                            </div>                                                                       
                                                        </div>                              
                                                    </div> <!-- child-menu -->                      
                                                </div>   <!-- vd_mega-menu-content --> 
                                            </li>  


                                            <li id="top-menu-3"  class="one-icon mega-li"> 
                                                <a href="javascript:" class="mega-link" data-action="click-trigger">
                                                    <span class="mega-icon"><i class="fa fa-globe"></i></span> 
                                                    <span class="badge vd_bg-green"><?php echo $this->session->userdata("language"); ?></span>        
                                                </a>
                                                <div style="width: 200px;" class="vd_mega-menu-content  width-xs-3 width-sm-4  center-xs-3 left-sm" data-action="click-target">
                                                    <div  class="child-menu">  
                                                        <div class="title"> 
                                                            <?php echo $this->session->userdata("language"); ?>  
                                                            <div class="vd_panel-menu">
                                                                <span onclick="ajaxview('<?php echo base_url(); ?>general/sys_config')" class="menu">
                                                                    <i class="fa fa-cog"></i>
                                                                </span>                                                            
                                                            </div>
                                                        </div>                 
                                                        <div class="content-list">	
                                                            <div  data-rel="scroll">	
                                                                <ul  class="list-wrapper pd-lr-10">
                                                                    <li> 
                                                                        <a href="<?php echo base_url() . "user/setlanguage/fr"?>"> 
                                                                            <div class="menu-icon vd_yellow"><i class="fa fa-leaf"></i></div> 
                                                                            <div class="menu-text"><?php echo $this->lang->line('fr'); ?></div> 
                                                                        </a> 
                                                                    </li>
                                                                    <li> 
                                                                        <a href="javascript:" class="forbiden"> 
                                                                            <div class="menu-icon vd_yellow"><i class="fa fa-leaf"></i></div> 
                                                                            <div class="menu-text"><?php echo $this->lang->line('en'); ?></div> 
                                                                        </a> 
                                                                    </li>
                                                                    <?php
                                                                    /*
                                                                    $lang = $this->config->item("sys_supported_language");
                                                                    $ar = explode(",", $lang);
                                                                    if ($ar) {
                                                                        foreach ($ar as $l) {
                                                                        }
                                                                    }*/
                                                                    ?> 
                                                                </ul>
                                                            </div>                                                                     
                                                        </div>                              
                                                    </div> <!-- child-menu -->                      
                                                </div>   <!-- vd_mega-menu-content -->         
                                            </li>  

                                            <li id="top-menu-profile" class="profile mega-li"> 
                                                <a href="javascript:" class="mega-link"  data-action="click-trigger"> 
                                                    <span style="border-radius:30px; margin: 0; padding: 2px;"  class="mega-image thumbnail">
                                                        <img src="<?php echo base_url().'dbfiles/user_profile/'.$this->session->userdata("user_profile_pic"); ?>" alt="(-_-)" />               
                                                    </span>
                                                    <span class="mega-name">
                                                        <?php echo element('username', $this->session->userdata('logdata')); ?> <i class="fa fa-caret-down fa-fw"></i> 
                                                    </span>
                                                </a> 
                                                <div class="vd_mega-menu-content  width-xs-2  left-xs left-sm" data-action="click-target">
                                                    <div class="child-menu"> 
                                                        <div class="content-list content-menu">
                                                            <ul class="list-wrapper pd-lr-10">
                                                                <li> <a href="javascript:" onclick="editProfile()"> <div class="menu-icon"><i class=" fa fa-trophy"></i></div> <div class="menu-text"> <?php echo $this->lang->line('myprofile'); ?></div> </a> </li>
                                                                <li> <a href="javascript:" onclick="change_pwd()"> <div class="menu-icon"><i class=" fa fa-lock"></i></div> <div class="menu-text"> <?php echo $this->lang->line('mypwd'); ?></div></a>  </li>
                                                                <li class="line"></li>   
                                                                <li> <a href="javascript:"> <div class="menu-icon"><i class=" fa fa-cogs"></i></div> <div class="menu-text forbiden"><?php echo $this->lang->line('setting'); ?></div> </a> </li>
                                                                <li> <a href="<?php echo base_url(); ?>logout"> <div class="menu-icon"><i class="  fa fa-sign-out"></i></div> <div class="menu-text"><?php echo $this->lang->line('logout'); ?></div> </a> </li>
                                                                <li class="line"></li>                
                                                                <li> <a href="javascript:"> <div class="menu-icon"><i class=" fa fa-question-circle"></i></div> <div class="menu-text forbiden"><?php echo $this->lang->line('onlinehelp'); ?></div> </a> </li>
                                                                <li> <a href="javascript:"> <div class="menu-icon"><i class=" glyphicon glyphicon-bullhorn"></i></div> <div class="menu-text forbiden"><?php echo $this->lang->line('reportcase'); ?></div> </a> </li>              
                                                            </ul>
                                                        </div> 
                                                    </div> 
                                                </div>     

                                            </li>               

                                            <li id="top-menu-settings" class="one-big-icon hidden-xs hidden-sm mega-li" data-intro="<strong>Toggle Right Navigation </strong><br/>On smaller device such as tablet or phone you can click on the middle content to close the right or left navigation." data-step=2 data-position="left"> 
                                                <a href="javascript:" class="mega-link"  data-action="toggle-navbar-right"> 
                                                    <span class="mega-icon">
                                                        <i class="fa fa-comments"></i> 
                                                    </span>          
                                                    <span class="badge vd_bg-green">1</span>               
                                                </a>              

                                            </li>
                                        </ul>
                                        <!-- Head menu search form ends -->                         
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- container --> 
            </div>
            <!-- vd_primary-menu-wrapper --> 

        </header>
        <!-- Header Ends --> 
        <div class="content">
            <div class="container">

                <div class="vd_content-wrapper">
                    <div class="vd_container">
                        <div  class="vd_content clearfix">