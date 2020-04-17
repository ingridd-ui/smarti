<?php $this->lang->load("sys_right_content", $this->session->userdata('language')); ?>
<div class="vd_navbar vd_nav-width vd_navbar-chat vd_bg-black-80 vd_navbar-right   ">
    <div class="navbar-tabs-menu clearfix">
        <div class="menu-container">               
            <div class="navbar-search-wrapper">
                <div class="navbar-search vd_bg-black-30">
                    <span class="append-icon"><i class="fa fa-search"></i></span>
                    <input type="text" placeholder="<?php echo $this->lang->line('search'); ?>" class="vd_menu-search-text no-bg no-bd vd_white width-70" name="search">
                    <div class="pull-right search-config">                                
                        <a  data-toggle="dropdown" href="javascript:void(0);" class="dropdown-toggle" ><span class="prepend-icon vd_grey"><i class="fa fa-cog"></i></span></a>
                        <ul role="menu" class="dropdown-menu">
                            <li><a href='javascript:'><?php echo $this->lang->line('activatechat'); ?></a></li>
                            <li><a href='javascript:'><?php echo $this->lang->line('fermerchat'); ?></a></li>
                            <li><a href='javascript:'><?php echo $this->lang->line('utilisateurexterne'); ?></a></li>
                            <li class="divider"></li>
                            <li><a href='javascript:'><?php echo $this->lang->line('config'); ?></a> </li>
                        </ul>                                    
                    </div>
                </div>
            </div>  
        </div>        

    </div>
    <div class="navbar-menu clearfix">
        <div class="content-list content-image content-chat">
            <ul class="list-wrapper no-bd-btm pd-lr-10">
                <li id="__interneuser" class="group-heading vd_bg-black-20"><?php echo $this->lang->line('interneuser'); ?></li>
                <li>  
                    <a href='javascript:'> 
                        <div class="menu-icon"><img src="<?php echo base_url().'dbfiles/user_profile/'.$this->session->userdata("user_profile_pic"); ?>" alt="(-_-)"></div> 
                        <div class="menu-text"><?php //echo element('username', $this->session->userdata('logdata')); ?>
                            <div class="menu-info">
                                <span class="menu-date"><?php //echo element('groupName', $this->session->userdata('logdata')); ?></span>                                                         
                            </div>
                        </div>
                        <div class="menu-badge"><span class="badge status vd_bg-green">&nbsp;</span></div> 
                    </a>
                </li>
                <hr style="margin: 10px;"/>
                <li id="__sghelpdesk" class="group-heading vd_bg-black-20"><?php echo $this->lang->line('sghelpdesk'); ?></li>
                <hr style="margin: 10px;"/>
                <li id="__utilisateurexterne" class="group-heading vd_bg-black-20"><?php echo $this->lang->line('utilisateurexterne'); ?></li>
            </ul>
        </div>


    </div>
    <div class="navbar-spacing clearfix">
    </div>
</div> 