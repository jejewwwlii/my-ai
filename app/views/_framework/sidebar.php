<div id="sidebar-wrapper">
    <ul class="sidebar-nav metismenu" id="menu1">
        <li>
            <a href="<?php echo BASE_URL; ?>"  class="always-on"><i class="fas fa-home"></i> <span>Dashboard</span></a>
        </li>
        <?php
            $s = Controller::sidebar()['sidebar'];
            foreach ($s as $key => $value) {
                echo '<li>';
                    if(!empty($value['grup_menu_url'])){
                        echo '<a href="'.BASE_URL.$value['grup_menu_url'].'" id="sidebar_'.$value['grup_menu_folder'].'">'.$value['grup_menu_icon'].' <span>'.$value['grup_menu_name'].'</span></a>';
                    }else{
                        if (array_key_exists('data', $value)) {
                            echo '<a href="#" class="has-arrow" id="'.$value['grup_menu_folder'].'">'.$value['grup_menu_icon'].' <span>'.$value['grup_menu_name'].'</span></a>';
                            echo '<ul aria-expanded="true" class="sub-menu" id="sidebar_'.$value['grup_menu_folder'].'">';
                                    foreach ($value['data'] as $keys => $values) {
                                        echo '<li><a href="'.BASE_URL.''.$values['grup_menu_url'].'">'.$values['grup_menu_name'].'</a></li>';
                                    }
                            echo '</ul>';
                        }
                    }
                echo '</li>';
            }
        ?>
    </ul>
</div>

<script>
    CURRENT_THEME = localStorage.getItem("theme");
    $(document).ready(function () {

        if (CURRENT_THEME == 'ns-dark') {
            $('#chg_Themes').click()
        }

    });

    let active = '';
    $(document).on('click', '.has-arrow', function () {
        $('#wrapper').removeClass('mobileToggled');
        $('#wrapper').removeClass('toggled');
        $('#wrapper').addClass('toggled');
        if(active == this.id){
            active = "";
        }
        else{
            active = this.id
        }
    });

    $(document).on('click', '#menu-toggle', function (e) {
        e.preventDefault()
        if(active != ""){
            
            setTimeout(function() {
                $('#'+active).click()
                $('#menu-toggle').click()
        }, 50);
        }
    });
</script>