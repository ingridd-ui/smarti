<div class="vd_navbar vd_nav-width vd_navbar-tabs-menu vd_navbar-left  ">
    <div class="navbar-tabs-menu clearfix">
        <span class="expand-menu" data-action="expand-navbar-tabs-menu">
            <span class="menu-icon menu-icon-left">
                <i class="fa fa-ellipsis-h"></i>                   
            </span>
            <span class="menu-icon menu-icon-right">
                <i class="fa fa-ellipsis-h"></i>       
            </span>                
        </span>
        <div class="menu-container">
            <div class="vd_mega-menu-wrapper">
                <div class="vd_mega-menu"  data-intro="<strong>Tabs Menu</strong><br/>Can be placed for dropdown menu, tabs, or user profile. Responsive for medium and small size navigation." data-step=3>
                    <ul class="mega-ul">
                        <li class="one-icon mega-li"> 
                            <a class="mega-link  vd_bg-red" href="javascript:void(0);" onclick="$('#lock_screen_page').fadeIn().removeClass('hide');">
                                <span class="mega-icon">
                                    <i class="fa fa-lock"></i>
                                </span>
                            </a>
                        </li>
                        <li id="bottom_menu_displayer" class="one-icon mega-li"> 
                            <a class="mega-link  vd_bg-yellow" href="javascript:void(0);">
                                <span class="mega-icon">
                                    <i class="fa fa-anchor"></i>
                                </span>
                            </a>
                        </li>
                        <li class="one-icon mega-li"> 
                            <a class="mega-link vd_bg-green " onclick="display_event_manager(this)" href="javascript:void(0);">
                                <span class="mega-icon">
                                    <i class="fa fa-calendar"></i>
                                </span>
                            </a>  
                        </li>  
                        <li class="one-icon mega-li"> 
                            <a class="mega-link vd_bg-blue" onclick="show_sys_infos(this)" href="javascript:void(0);">
                                <span class="mega-icon">
                                    <i class="fa fa-info"></i>
                                </span>
                            </a>     
                        </li>      
                    </ul>                        	
                </div>                
            </div>
        </div>                                                   
    </div>
    <div class="ks-logo-owner">
        <a href="<?php echo base_url(); ?>general/manual_utilisation" class="thumbnail">
            <img style="height:130px;" id="_this_intitution_logo" src="<?php echo base_url() . "assets/img/sys/logo_aide.png"; ?>">
        </a>
    </div>
    <div class="navbar-menu clearfix">

        <div class="vd_menu">
            <ul>
                <?php
                $this->CI = & get_instance();
                $this->CI->load->model('sys/manuel');
                $rs = new Manuel();
                $module = $rs->getModule();
                $topic = $rs->getTopic();
                $this->lang->load("sys_userguide", $this->session->userdata('language'));
                if ($module) {
                    foreach ($module as $mod) {
                        echo '
                           <li>
                            <a data-action="click-trigger" href="javascript:">
                                <span class="menu-icon"><i class="' . $mod->icon . '"> </i></span>
                                <span class="menu-text">' . $this->lang->line($mod->code) . '</span>
                      ';

                        $topic = $rs->findRecords(array("idUgmodule"), array($mod->id));
                        $isDropable = FALSE;

                        if (sizeof($topic) > 0) {
                            echo '<span class="menu-badge"><span class="badge vd_bg-black-30"><i class="fa fa-angle-down"></i></span></span>';
                            $isDropable = TRUE;
                        }

                        echo '</a>';
                        if ($isDropable) {
                            echo '
                                <div data-action="click-target" class="child-menu">
                                    <ul class="clearfix">
                                       
                                ';
                        }


                        if (sizeof($topic) > 0) {
                            foreach ($topic as $rowNum) {
                                echo '
                                <li> <a href="javascript:" onclick="get_topic_content(' . $rs->getFieldValue("id", $rowNum) . ')" > 
                                                <span class="menu-text">' . $rs->getFieldValue("description", $rowNum) . '</span> 
                                            </a>   
                                        </li>
                                  ';
                            }
                        }
                        echo '</li>';
                        if ($isDropable) {
                            echo '</ul>
                              </div>
                                ';
                        }
                    }
                }
                ?>
            </ul>
            <!-- Head menu search form ends -->         </div>             
    </div>

    <div class="navbar-spacing clearfix">
    </div>
    <div class="vd_menu vd_navbar-bottom-widget">
        <ul>
            <li>
                <a href="<?php echo base_url(); ?>logout">
                    <span class="menu-icon"><i class="fa fa-sign-out"></i></span>          
                    <span class="menu-text"><?php echo $this->lang->line("LOGOUT"); ?></span>             
                </a>

            </li>

        </ul>
    </div>     
</div> 
<div id="_ks_content_"> <!-- is closed in foooter -->     

