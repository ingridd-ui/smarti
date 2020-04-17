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
                            <a class="mega-link  vd_bg-red" href="<?php echo base_url(); ?>logout">
                                <span class="mega-icon">
                                    <i class="fa fa-sign-out"></i>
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
<!--        <a href="javascript:" class="thumbnail">
            <img id="_this_intitution_logo" src="<?php echo base_url() . "assets/img/sys/bf_armorie.png"; ?>">
        </a>-->
        <a href="javascript:" onclick="sys_edit_institution(this)" class="thumbnail">
            <img style="background: #1B9C5B;" id="_this_intitution_logo" src="<?php echo base_url() . "dbfiles/company_profile/" . $this->session->userdata('logo'); ?>">
        </a>
    </div>
    <div class="navbar-menu clearfix">

        <div class="vd_menu">
            <ul>
                <?php
                $this->CI = & get_instance();
                $this->CI->load->model('sys/menu_etudiant');
                $rs = new Menu_etudiant();
                $module = $rs->getModule();
                $menu = $rs->getMenu();
                if ($module) {
                    $this->lang->load("sys_menu_etudiant", $this->session->userdata('language'));
                    foreach ($module as $mod) {
                        $data_action = ($mod->ajax_url) ? 'data-action="click-menu-trigger" ' : "";
                        $mod_http_url = ($mod->ajax_url) ? "javascript:" : base_url() . $mod->url;
                        $mode_ajax_url = ($mod->ajax_url && $mod->url !== "" && !is_null($mod->url)) ? "onclick=\"ajaxview('" . base_url() . $mod->url . "',null,null,this)\"" : "";
                        echo '
                           <li>
                            <a ' . $data_action . ' href="' . $mod_http_url . '"  ' . $mode_ajax_url . '>
                                <span class="menu-icon"><i class="' . $mod->icon . '"> </i></span>
                                <span class="menu-text">' . $this->lang->line($mod->code) . '</span>
                      ';

                        $menu_indepen = $rs->findRecords(array("idModule", "typeMenu"), array($mod->id, 1));
                        $menuTrans = $rs->findRecords(array("idModule", "typeMenu"), array($mod->id, 2));
                        $menuReport = $rs->findRecords(array("idModule", "typeMenu"), array($mod->id, 3));
                        $menuPara = $rs->findRecords(array("idModule", "typeMenu"), array($mod->id, 4));
                        $isDropable = FALSE;
                        if (sizeof($menu_indepen) > 0 || sizeof($menuTrans) > 0 || sizeof($menuReport) > 0 || sizeof($menuPara) > 0) {
                            echo '<span class="menu-badge"><span class="badge vd_bg-black-30"><i class="fa fa-angle-down"></i></span></span>';
                            $isDropable = TRUE;
                        }

                        echo '</a>';
                        if ($isDropable) {
                            echo '
                                <div data-action="click-menu-target" class="child-menu">
                                    <ul class="clearfix">
                                       
                                ';
                        }


                        if (sizeof($menu_indepen) > 0) {
                            foreach ($menu_indepen as $rowNum) {
                                //negatif value of typemenu mean it is a sub menu id

                                $submenu_indepen = $rs->findRecords(array("idModule", "typeMenu"), array($mod->id, -1 * $rs->getFieldValue("id", $rowNum)));
                                if (sizeof($submenu_indepen) > 0) {
                                    echo '
                                    <li> 
                                            <a data-action="click-menu-trigger" href="javascript:" class=""> 
                                             <span class="menu-text">' . $this->lang->line($rs->getFieldValue("code", $rowNum)) . '</span> 
                                        <span class="menu-badge"><span class="badge vd_bg-black-30"><i class="fa fa-angle-down"></i></span></span>
                                </a> 
                                <div data-action="click-menu-target" class="child-menu" style="display: none;">
                                    <ul class="clearfix">';
                                    foreach ($submenu_indepen as $subrowNum) {
                                        $http_url = ($rs->getFieldValue("ajax_url", $subrowNum)) ? "javascript:" : base_url() . $rs->getFieldValue("url", $subrowNum);
                                        $ajax_url = ($rs->getFieldValue("ajax_url", $subrowNum)) ? "onclick=\"ajaxview('" . base_url() . $rs->getFieldValue("url", $subrowNum) . "',null,null,this)\"" : "";
                                        echo '
                                                            <li> <a href="' . $http_url . '" ' . $ajax_url . '> 
                                                                     <span class="menu-text">' . $this->lang->line($rs->getFieldValue("code", $subrowNum)) . '</span> 
                                                                </a>   
                                                            </li>';
                                    }
                                    echo '</ul>
                                                            </div>               
                                                           </li>';
                                } else {
                                    $http_url = ($rs->getFieldValue("ajax_url", $rowNum)) ? "javascript:" : base_url() . $rs->getFieldValue("url", $rowNum);
                                    $ajax_url = ($rs->getFieldValue("ajax_url", $rowNum)) ? "onclick=\"ajaxview('" . base_url() . $rs->getFieldValue("url", $rowNum) . "',null,null,this)\"" : "";
                                    echo '
                                <li> <a href="' . $http_url . '" ' . $ajax_url . '> 
                                                <span class="menu-text">' . $this->lang->line($rs->getFieldValue("code", $rowNum)) . '</span> 
                                            </a>   
                                        </li>
                                  ';
                                }
                            }
                        }

                        if (sizeof($menuTrans) > 0) {
                            echo '
                             <li> 
                                <a data-action="click-menu-trigger" href="javascript:" class=""> 
                                    <span class="menu-text">' . $this->lang->line('transaction') . '</span> 
                                    <span class="menu-badge"><span class="badge vd_bg-black-30"><i class="fa fa-angle-down"></i></span></span>
                                </a> 
                                <div data-action="click-menu-target" class="child-menu" style="display: none;">
                                    <ul class="clearfix">';
                            foreach ($menuTrans as $rowNum) {
                                $http_url = ($rs->getFieldValue("ajax_url", $rowNum)) ? "javascript:" : base_url() . $rs->getFieldValue("url", $rowNum);
                                $ajax_url = ($rs->getFieldValue("ajax_url", $rowNum)) ? "onclick=\"ajaxview('" . base_url() . $rs->getFieldValue("url", $rowNum) . "',null,null,this)\"" : "";
                                echo '
                                  <li> <a href="' . $http_url . '" ' . $ajax_url . '> 
                                                <span class="menu-text">' . $this->lang->line($rs->getFieldValue("code", $rowNum)) . '</span> 
                                            </a>   
                                        </li>
                                  ';
                            }
                            echo '</ul>
                                </div>               
                            </li> 
                                ';
                        }

                        if (sizeof($menuReport) > 0) {
                            echo '
                             <li> 
                                <a data-action="click-menu-trigger" href="javascript:" class=""> 
                                    <span class="menu-text">' . $this->lang->line('report') . '</span> 
                                    <span class="menu-badge"><span class="badge vd_bg-black-30"><i class="fa fa-angle-down"></i></span></span>
                                </a> 
                                <div data-action="click-menu-target" class="child-menu" style="display: none;">
                                    <ul class="clearfix">';
                            foreach ($menuReport as $rowNum) {
                                $http_url = ($rs->getFieldValue("ajax_url", $rowNum)) ? "javascript:" : base_url() . $rs->getFieldValue("url", $rowNum);
                                $ajax_url = ($rs->getFieldValue("ajax_url", $rowNum)) ? "onclick=\"ajaxview('" . base_url() . $rs->getFieldValue("url", $rowNum) . "',null,null,this)\"" : "";
                                echo '
                                  <li> <a href="' . $http_url . '" ' . $ajax_url . '> 
                                                <span class="menu-text">' . $this->lang->line($rs->getFieldValue("code", $rowNum)) . '</span> 
                                            </a>   
                                        </li>
                                  ';
                            }
                            echo '</ul>
                                </div>               
                            </li> 
                                ';
                        }

                        if (sizeof($menuPara) > 0) {
                            echo '
                             <li> 
                                <a data-action="click-menu-trigger" href="javascript:" class=""> 
                                    <span class="menu-text">' . $this->lang->line('parameter') . '</span> 
                                    <span class="menu-badge"><span class="badge vd_bg-black-30"><i class="fa fa-angle-down"></i></span></span>
                                </a> 
                                <div data-action="click-menu-target" class="child-menu" style="display: none;">
                                    <ul class="clearfix">';
                            foreach ($menuPara as $rowNum) {
                                $http_url = ($rs->getFieldValue("ajax_url", $rowNum)) ? "javascript:" : base_url() . $rs->getFieldValue("url", $rowNum);
                                $ajax_url = ($rs->getFieldValue("ajax_url", $rowNum)) ? "onclick=\"ajaxview('" . base_url() . $rs->getFieldValue("url", $rowNum) . "',null,null,this)\"" : "";
                                echo '
                                  <li> <a href="' . $http_url . '" ' . $ajax_url . '> 
                                                <span class="menu-text">' . $this->lang->line($rs->getFieldValue("code", $rowNum)) . '</span> 
                                            </a>   
                                        </li>
                                  ';
                            }
                            echo '</ul>
                                </div>               
                            </li> 
                                ';
                        }

                        
                        if ($isDropable) {
                            echo '</ul>
                              </div>
                                ';
                        }
                        echo '</li>';
                    }
                }
                ?>
            </ul>
            <!-- Head menu search form ends -->         
        </div>             
    </div>
    <!--div class="bottom_carousel">
        <div id="btm_caroussel" style="height: 200px;" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#btm_caroussel" data-slide-to="0" class="active"></li>
                <li data-target="#btm_caroussel" data-slide-to="1"></li>
                <li data-target="#btm_caroussel" data-slide-to="2"></li>
            </ol>

            <div class="carousel-inner">
                <div class="item">

                    <div class="carousel-caption">
                        ...
                    </div>
                </div>

                <div class="item">
                    <img src="..." alt="...">
                    <div class="carousel-caption">
                        <h3>...</h3>
                        <p>...</p>
                    </div>
                </div>

                <div class="item active">
                    <div class="carousel-caption">
                        <h3>dds</h3>
                        <p>...</p>
                    </div>
                </div>

            </div>

            <a class="left carousel-control" href="#btm_caroussel" data-slide="prev">
                <span class="glyphicon glyphicon-chevron-left"></span>
            </a>
            <a class="right carousel-control" href="#btm_caroussel" data-slide="next">
                <span class="glyphicon glyphicon-chevron-right"></span>
            </a>
        </div>

    </div-->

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

