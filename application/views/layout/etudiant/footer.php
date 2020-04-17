</div><!-- _ks_content_in in leftContent.php --> 

</div><!-- .vd_content in header--> 
</div><!-- .vd_container in header --> 
</div> <!-- .vd_content-wrapper  in header--> 


</div> <!-- .container in header --> 
</div><!-- .content in header-->
<style>
    .bottom_menu_title_21{
        font-size:18px;
        padding: 6px 0 0;
    }
</style>


<!-- Footer Start -->
<footer class="footer-1"  id="footer">      
    <div class="vd_bottom ">
        <div class="container">
            <div class="row">
                <div class=" col-xs-12 ac">
                    <div class="copyright">
                        Copyright &copy;2014  Koriss Service. All Rights Reserved  | koriss.service@gmail.com
                    </div>
                </div>
            </div><!-- row -->
        </div><!-- container -->
    </div>
</footer>
<!-- Footer END -->


<div id="_bottom_menu" class="vd_chat-menu hidden-xs hide">
    <div class="vd_mega-menu-wrapper">
        <div class="vd_mega-menu">
            <ul class="mega-ul">



                <li class="one-big-icon mega-li mgl-10"> 
                    <a data-action="click-trigger" href="javascript:void(0);" class="mega-link vd_bg-green">
                        <span class="mega-icon">
                            <i class="fa fa-history"></i>
                        </span>
                        <span id="number_of_opened_wind" class="badge vd_bg-red">0</span>
                    </a>
                    <div data-action="click-target" class="vd_mega-menu-content  open-top width-xs-4 width-md-5 width-lg-4 center-xs-4" style="display: none;">
                        <div class="child-menu">  
                            <div class="title"> 
                                <?php echo $this->lang->line('openedwindow'); ?>
                                <div class="vd_panel-menu">
                                    <span class="menu" data-placement="bottom" data-toggle="tooltip" data-original-title="Task Setting">
                                        <i class="fa fa-cog"></i>
                                    </span>                                                                              
                                </div>
                            </div>                 
                            <div class="content-list content-image">	
                                <div data-rel="scroll" class="mCustomScrollbar _mCS_7" style="overflow: hidden;"><div style="position: relative; height: 100%; overflow: hidden; max-width: 100%; max-height: 400px;" id="mCSB_7" class="mCustomScrollBox mCS-light"><div style="position: relative; top: 0px;" class="mCSB_container">
                                            <ul id="opened_window_content_link" class="list-wrapper pd-lr-10">

                                            </ul>


                                        </div><div style="position: absolute; display: block; opacity: 0;" class="mCSB_scrollTools"><div class="mCSB_draggerContainer"><div oncontextmenu="return false;" style="position: absolute; top: 0px; height: 365px;" class="mCSB_dragger"><div style="position: relative; line-height: 365px;" class="mCSB_dragger_bar"></div></div><div class="mCSB_draggerRail"></div></div></div></div></div>
                                <div style="" class="closing text-center">
                                    <a onclick="clear_bottom_menu_link()" href="javascript:"><?php echo $this->lang->line('closeallwindow'); ?><i class="fa fa-angle-double-right"></i></a>
                                </div>                                                                       
                            </div>                              
                        </div>
                    </div>
                </li>  


                <li class="one-big-icon mega-li mgl-10"> 
                    <a data-action="click-trigger" href="javascript:void(0);" class="mega-link vd_bg-yellow">
                        <span class="mega-icon">
                            <i class="fa fa-headphones"></i>
                        </span>
                        <span class="badge vd_bg-red">0</span>
                    </a>
                </li>  


                <li class="profile mega-li pdlr-15 bordered"> 
                    <a data-action="click-trigger" href="javascript:" class="mega-link"> 
                        <span class="menu-name">
                            <i class="fa fa-comments append-icon"></i> Chat
                        </span>
                    </a> 
                </li>  
                <!--li class="profile border-left mega-li"> 
                    <a data-action="chat-close" href="javascript:void(0);" class="mega-link pd-10"> 
                        <span class="mega-icon">
                            <i class="fa fa-sign-out"></i>
                        </span>
                    </a> 
                </li-->        
                <li class="one-icon mega-li mgl-10"> 
                    <a id="_bottom_menu_hidder" onclick="$('#_bottom_menu').addClass('hide');"  href="javascript:void(0);" class="mega-link vd_bg-red">
                        <span class="mega-icon">
                            <i class="fa fa-sign-out"></i>
                        </span>
                    </a>

                </li>
            </ul>
            <!-- Head menu search form ends -->  
        </div>   
    </div>      
</div>


</div>

<!-- Issa -->
<!-- Head SCRIPTS -->
<!-- Javascript =============================================== --> 
<!-- Placed at the end of the document so the pages load faster --> 


<!--
     Must be inclued 
     \\START//
-->


<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/theme.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/custom/lang/<?php echo $this->session->userdata('language'); ?>_lang.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/custom/custom.js"></script>






<!--
     Must be inclued 
     \\END//
-->

<!--
  auto include
-->
<?php
echo $this->viewloader->get_includes('all');
?>




<!-- .vd_body END  -->
<a id="back-top" href="javascript:" data-action="backtop" class="vd_back-top visible"> <i class="fa  fa-angle-up"> </i> </a>

<!--
<a class="back-top" href="javascript:" id="back-top"> <i class="icon-chevron-up icon-white"> </i> </a> -->


<!--[if lt IE 9]>
  <script type="text/javascript" src="js/excanvas.js"></script>      
<![endif]-->


<script type="text/javascript">
    //langue full calendar
    !function(a){"function"==typeof define&&define.amd?define(["jquery","moment"],a):a(jQuery,moment)}(function(a,b){(b.defineLocale||b.lang).call(b,"fr",{months:"janvier_février_mars_avril_mai_juin_juillet_août_septembre_octobre_novembre_décembre".split("_"),monthsShort:"janv._févr._mars_avr._mai_juin_juil._août_sept._oct._nov._déc.".split("_"),weekdays:"dimanche_lundi_mardi_mercredi_jeudi_vendredi_samedi".split("_"),weekdaysShort:"dim._lun._mar._mer._jeu._ven._sam.".split("_"),weekdaysMin:"Di_Lu_Ma_Me_Je_Ve_Sa".split("_"),longDateFormat:{LT:"HH:mm",LTS:"LT:ss",L:"DD/MM/YYYY",LL:"D MMMM YYYY",LLL:"D MMMM YYYY LT",LLLL:"dddd D MMMM YYYY LT"},calendar:{sameDay:"[Aujourd'hui à] LT",nextDay:"[Demain à] LT",nextWeek:"dddd [à] LT",lastDay:"[Hier à] LT",lastWeek:"dddd [dernier à] LT",sameElse:"L"},relativeTime:{future:"dans %s",past:"il y a %s",s:"quelques secondes",m:"une minute",mm:"%d minutes",h:"une heure",hh:"%d heures",d:"un jour",dd:"%d jours",M:"un mois",MM:"%d mois",y:"un an",yy:"%d ans"},ordinalParse:/\d{1,2}(er|)/,ordinal:function(a){return a+(1===a?"er":"")},week:{dow:1,doy:4}}),a.fullCalendar.datepickerLang("fr","fr",{closeText:"Fermer",prevText:"Précédent",nextText:"Suivant",currentText:"Aujourd'hui",monthNames:["janvier","février","mars","avril","mai","juin","juillet","août","septembre","octobre","novembre","décembre"],monthNamesShort:["janv.","févr.","mars","avr.","mai","juin","juil.","août","sept.","oct.","nov.","déc."],dayNames:["dimanche","lundi","mardi","mercredi","jeudi","vendredi","samedi"],dayNamesShort:["dim.","lun.","mar.","mer.","jeu.","ven.","sam."],dayNamesMin:["D","L","M","M","J","V","S"],weekHeader:"Sem.",dateFormat:"dd/mm/yy",firstDay:1,isRTL:!1,showMonthAfterYear:!1,yearSuffix:""}),a.fullCalendar.lang("fr",{buttonText:{month:"Mois",week:"Semaine",day:"Jour",list:"Mon planning"},allDayHtml:"Toute la<br/>journée",eventLimitText:"en plus"})});

                        $(document).ready(function () {
                            $('#_change_to_fr').click(function () {
                                var urls = "<?php echo base_url(); ?>user/language/fr";
                                $.ajax({
                                    type: "POST",
                                    url: urls,
                                    success: function () {
                                        location.reload();
                                    },
                                });
                            });
                            $('#_change_to_en').click(function () {
                                var urls = "<?php echo base_url(); ?>user/language/en";
                                $.ajax({
                                    type: "POST",
                                    url: urls,
                                    success: function () {
                                        location.reload();
                                    },
                                });
                            });

                            $('#btm_caroussel').carousel();

                        });

                        function editProfile() {
                            ajaxpopupform("<?php echo base_url(); ?>user/profile");
                        }


                        function change_pwd() {
                            ajaxpopupform("<?php echo base_url(); ?>user/change_pwd", "", "", "medium");
                        }

                        function sys_edit_institution(me) {
                            $("#institution_rec_datatable").attr("currentEdit", $(me).attr("id"));
                            ajaxpopupform("<?php echo base_url(); ?>institution/edit_institution", false, false, "lg");
                        }

                        function unlock() {
                            try {


                                if ($.trim($("#unlock_login").val()) == "" || $.trim($("#unlock_pwd").val()) == "") {
                                    notify("<?php echo $this->lang->line('requiredfield'); ?>", null, "warning");
                                    return 0;
                                }
                                wait("body");
                                $.ajax({
                                    type: "POST",
                                    data: {
                                        email: $("#unlock_login").val(),
                                        password: $("#unlock_pwd").val(),
                                        typeLogin: "<?php echo md5("admin"); ?>"
                                    },
                                    url: "<?php echo base_url() ?>user/check_login",
                                    success: function (data) {
                                        unwait();
                                        result = isjson(data);
                                        if (result) {
                                            switch ($.trim(result.status)) {
                                                case 'success':
                                                    $("#lock_screen_page").fadeOut().addClass("hide");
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
                                                default:
                                                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                                                    notify("<?php echo $this->lang->line('login_contact_admin'); ?>", null, "info");

                                            }
                                            /* if ($.trim(result.status) == 'success') {
                                             window.location = result.redirection;
                                             } else {
                                             notify("<?php echo $this->lang->line('loginfail'); ?>", null, "error");
                                             }*/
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

                        function set_placeholder(me) {
                            $("#search_content").attr("placeholder", $(me).attr("data-placeholder"))
                        }

                        function execute_search(me) {
                            if ($.trim($("#search_content").val()) == "" || $.trim($("#search_content").val()) == ";") {
                                return false;
                            }
                            var param = "option=" + $("input[name=search_option]:checked").val() + "&seach_content=" + $("#search_content").val();
                            ajaxview('<?php echo base_url(); ?>general/execute_search', null, param);
                        }

                        function searching_word(e, me) {
                            if (e.keyCode == 13 || e.which == 13) {
                                execute_search(me);
                                return false;
                            }
                            return true;
                        }

</script>


</body>

</html>