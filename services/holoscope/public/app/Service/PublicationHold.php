<?php
declare(strict_types=1);

namespace HoloScope\Service;

use HoloScope\Http\Response;

/** Temporary, reversible withdrawal of the exact owner-approved article cohort. */
final class PublicationHold
{
    // Source audit: 20261203-040339-auto-1241, manifest SHA-256
    // 1e60c175b564c0981014316e33bdb0319c727d5c3a8c0ce6042d6073854f2d2d
    private const STREAMS = [
        'cecilia-immergreen-5tmjoi-ycxo' => '5TMjoI_YCxo',
        'cecilia-immergreen-6-gchucqaea' => '6-gCHucQaeA',
        'cecilia-immergreen-72peil3truy' => '72PEIl3TruY',
        'cecilia-immergreen-7mhayp7ccog' => '7mHAyp7ccog',
        'cecilia-immergreen-8mrs-il8fio' => '8MRs-IL8fIo',
        'cecilia-immergreen-a4-rphugkwo' => 'a4-rPhUGKwo',
        'cecilia-immergreen-aswq8gjjs3q' => 'ASWq8gjJS3Q',
        'cecilia-immergreen-bd01pgu5990' => 'bD01pgu5990',
        'cecilia-immergreen-c0-x6y3qnvq' => 'C0_X6Y3QnVQ',
        'cecilia-immergreen-c3unnvsnfte' => 'c3UNnvsnftE',
        'cecilia-immergreen-dd6lvpcpcfw' => 'dd6LVPcPCFw',
        'cecilia-immergreen-de7wl-ylk8y' => 'DE7WL-YLk8Y',
        'cecilia-immergreen-dqqxze1ll04' => 'DQqxZe1ll04',
        'cecilia-immergreen-dydsybih5za' => 'dyDSyBih5ZA',
        'cecilia-immergreen-el-x3hi6kgg' => 'el-x3hi6KGg',
        'cecilia-immergreen-elznifr7ghu' => 'elznIfr7GhU',
        'cecilia-immergreen-en1p8wn0ocs' => 'en1p8Wn0oCs',
        'cecilia-immergreen-fdyt6xrrrqw' => 'fdYT6XrrrQw',
        'cecilia-immergreen-fjeh2hs21v0' => 'fJeH2hs21v0',
        'cecilia-immergreen-fr82undw1tu' => 'Fr82undw1tU',
        'cecilia-immergreen-gt1oo94-lqq' => 'gT1oO94-lqQ',
        'cecilia-immergreen-halmri2dvqo' => 'hALmRi2DVqo',
        'cecilia-immergreen-hdhi3lq9evy' => 'HdHI3lQ9EvY',
        'cecilia-immergreen-hgn3k-x7quk' => 'hgN3k_x7QUk',
        'cecilia-immergreen-kd4wafxu20' => '_KD4WaFxU20',
        'elizabeth-rose-bloodflame-4bwfw5fmbu0' => '4bWfw5fMbu0',
        'elizabeth-rose-bloodflame-6oond7ng5mo' => '6oONd7NG5Mo',
        'elizabeth-rose-bloodflame-bnovsolrayg' => 'bNoVsoLRaYg',
        'elizabeth-rose-bloodflame-bv-oic4pawa' => 'bV_OIC4PAWA',
        'elizabeth-rose-bloodflame-bvkentrczym' => 'bvkenTRCZyM',
        'elizabeth-rose-bloodflame-dayhaph3ozy' => 'daYHapH3ozY',
        'elizabeth-rose-bloodflame-euoffd-l-zm' => 'euOFfD-l-zM',
        'elizabeth-rose-bloodflame-fxvyybibna8' => 'fxvyyBIBNA8',
        'elizabeth-rose-bloodflame-gw0dzbpktg4' => 'Gw0dZbPKTG4',
        'elizabeth-rose-bloodflame-h6oue5mpjfk' => 'H6OuE5MPjFk',
        'elizabeth-rose-bloodflame-hfnedol3ozw' => 'hFnEdol3oZw',
        'fuwamoco-3e7-vsg4jkk' => '3e7_vsg4jkk',
        'fuwamoco-4gilwiqvyvo' => '4giLWiqvyVo',
        'fuwamoco-5273x0y2r-q' => '5273X0y2R_Q',
        'fuwamoco-5ssgfrvqnta' => '5SsgFrvQntA',
        'fuwamoco-63je6o-o6b8' => '63je6O_O6b8',
        'fuwamoco-6f8z7mngzcs' => '6F8Z7MngZCs',
        'fuwamoco-6txwzjxeoxk' => '6TXwZjXEoxk',
        'fuwamoco-84qtwyyacok' => '84qTwyYaCOk',
        'fuwamoco-8s-il8lmzsi' => '8s_IL8LmZSI',
        'fuwamoco-9h0tvsy-nsk' => '9H0TVSY_Nsk',
        'fuwamoco-9ljnauqwk3s' => '9LjnAuqWK3s',
        'fuwamoco-a3l6-vhtp4o' => 'a3l6_Vhtp4o',
        'fuwamoco-ak-6wb05hy' => '_aK_6Wb05hY',
        'fuwamoco-asf0b50skm0' => 'ASF0b50sKM0',
        'fuwamoco-azlkexckuf0' => 'AZlKexCKuF0',
        'fuwamoco-b0sah9if6he' => 'B0sah9if6hE',
        'fuwamoco-b9ddlov3atm' => 'b9dDLOv3AtM',
        'fuwamoco-bj8yvihvgr0' => 'Bj8yvIhvGr0',
        'fuwamoco-bjtau9gwbvg' => 'bjtaU9Gwbvg',
        'fuwamoco-buou7bim9eq' => 'bUOu7BiM9eQ',
        'fuwamoco-catnzdoqmsu' => 'cATnzDoQmSU',
        'fuwamoco-cnvbzjhkyos' => 'CNvbzjhKyos',
        'fuwamoco-crelh1oxgqm' => 'creLh1oxGQM',
        'fuwamoco-cyveiwlpkw0' => 'cYvEiwlPkW0',
        'fuwamoco-d-rsllxtqwc' => 'D-rsLLXTQwc',
        'fuwamoco-d64322yvnle' => 'd64322YVnLE',
        'fuwamoco-djigibkodoo' => 'DjiGIBKoDOo',
        'fuwamoco-djnwwlizdkw' => 'DjnwwLIZdKw',
        'fuwamoco-dtk93dpo45w' => 'DTK93dPo45w',
        'fuwamoco-ea-pj-igroo' => 'EA_Pj_iGRoo',
        'fuwamoco-ekvbp9egdlc' => 'eKVBp9EgDLc',
        'fuwamoco-fkj2afly4o0' => 'FKj2AFly4o0',
        'fuwamoco-frmyawu805k' => 'FrMyAWu805k',
        'fuwamoco-fyv1xt0tslq' => 'fYv1XT0TsLQ',
        'fuwamoco-g84bwxoenxu' => 'G84bwXOEnxU',
        'fuwamoco-g9kmf-5nwvs' => 'G9kMF-5nwvs',
        'fuwamoco-gg4hh81iaja' => 'Gg4hh81iAjA',
        'fuwamoco-gh0wirt81bo' => 'Gh0wIrt81Bo',
        'fuwamoco-ghj2aijybya' => 'Ghj2aiJybyA',
        'fuwamoco-gkbeoxwiy1c' => 'GKBeOXWiY1c',
        'fuwamoco-gmzlq3lebos' => 'gMzLq3lebos',
        'fuwamoco-gp7gelaw0xu' => 'gp7geLAW0XU',
        'fuwamoco-gp9gxn54nrw' => 'Gp9gXn54nRw',
        'fuwamoco-guzbsvbiwuq' => 'guZbSvbiWUQ',
        'fuwamoco-gwcblhmnwjq' => 'GwCBlhmnwjQ',
        'fuwamoco-h27za4dkaow' => 'h27ZA4dkaow',
        'fuwamoco-hbhpdkv89uw' => 'hbhpDKV89Uw',
        'fuwamoco-scyvetrfeo' => '_scYvetrFEo',
        'gigi-murin-2yxygy75pzg' => '2YxyGY75pzg',
        'gigi-murin-5bshkwcfss0' => '5bSHkwCfSs0',
        'gigi-murin-5eijfy-ikko' => '5EIjfy_ikKo',
        'gigi-murin-6ej5l6nxyvw' => '6EJ5L6NXYvw',
        'gigi-murin-9stxm1vzrza' => '9STXm1VZRzA',
        'gigi-murin-aqb78zfsse8' => 'AqB78zFsse8',
        'gigi-murin-b8zld4x1jkk' => 'b8ZlD4X1JKk',
        'gigi-murin-bxtwbweje-g' => 'bxtWBWEjE_g',
        'gigi-murin-c95nrnwsbo0' => 'C95nRnWsBo0',
        'gigi-murin-cmreiopmscg' => 'cMReIopmScg',
        'gigi-murin-cmxb35xmpqi' => 'cmxb35XmpqI',
        'gigi-murin-cp17jocypxw' => 'cp17jocYpXw',
        'gigi-murin-cx-s6jb4ljc' => 'Cx_S6Jb4ljc',
        'gigi-murin-cxbrnqvzxva' => 'CxBrNqVZxvA',
        'gigi-murin-d7vpdjhipp8' => 'D7VPDjhIpp8',
        'gigi-murin-fftmja3tuu0' => 'fFtmja3tUu0',
        'gigi-murin-fxqzlpescuk' => 'fXQzLPESCUk',
        'gigi-murin-fzz-run5dgw' => 'fZz-rUn5DGw',
        'gigi-murin-g6ixolqf4bq' => 'g6ixOLQf4BQ',
        'gigi-murin-g7cpt-hpsxq' => 'g7CPT_hPSXQ',
        'gigi-murin-gtmtat7k9au' => 'GtmTAt7k9aU',
        'hakos-baelz-1boskhlvgxq' => '1bOskhLVGxQ',
        'hakos-baelz-1cn8rp-ttoi' => '1cn8rP-tTOI',
        'hakos-baelz-4lgeurx0ifm' => '4lgeURx0IFM',
        'hakos-baelz-5vyiwt2gxua' => '5vyIWT2gxUA',
        'hakos-baelz-5whmvfrodl0' => '5whmVFrodL0',
        'hakos-baelz-7sabjhouwse' => '7SabJhOuwSE',
        'hakos-baelz-8zezs0m-cmk' => '8ZeZs0M_CMk',
        'hakos-baelz-9g6sya73utc' => '9G6sya73UTc',
        'hakos-baelz-9gtlwdjlw3u' => '9GTlWDJlw3U',
        'hakos-baelz-9o9-ocrgxve' => '9O9-oCrGXVE',
        'hakos-baelz-a4c9fdcdfjk' => 'a4c9FdCdfJk',
        'hakos-baelz-c4hq3t3nx18' => 'C4hq3t3Nx18',
        'hakos-baelz-ejdakki2ata' => 'ejdAkKi2atA',
        'hakos-baelz-fd9bztkxqvk' => 'Fd9BzTKXQVk',
        'hakos-baelz-fpnrw6otd0w' => 'FPnRw6oTD0w',
        'hakos-baelz-frihkf4ek-0' => 'FRIHkf4EK-0',
        'hakos-baelz-ftow6brcujy' => 'FTOw6brCujY',
        'hakos-baelz-g-6-iwybvxs' => 'G_6-IWyBVXs',
        'hakos-baelz-g6lfd8f1kqi' => 'G6lFd8F1KqI',
        'hakos-baelz-gzqlkhjpa3a' => 'gzQLKhJpA3A',
        'hakos-baelz-h1jugplou7i' => 'h1juGPlOu7I',
        'hakos-baelz-hjo8vhvoosi' => 'HjO8vHvoOsI',
        'hakos-baelz-hzda8g-tqag' => 'hzdA8g_tQAg',
        'hakos-baelz-i6cw8m6r-ta' => 'i6Cw8m6R_TA',
        'hakos-baelz-ihamdak7xey' => 'iHaMdak7XEY',
        'hakos-baelz-jmeh-6nxnwa' => 'jmEH-6NxnwA',
        'hakos-baelz-jthvvjfsguk' => 'jTHvvjFsgUk',
        'hakos-baelz-k-nzpc7pewk' => 'K-nZPc7pewk',
        'hakos-baelz-kk-oyt-on9a' => 'KK-oYt-oN9A',
        'hakos-baelz-las46qlpbc0' => 'lAS46QLpBc0',
        'hakos-baelz-leonzmipwoq' => 'lEOnZmIpWOQ',
        'hakos-baelz-li9iipil3iy' => 'lI9IiPil3iY',
        'hakos-baelz-lvydjpu-qi4' => 'lvyDjPu-Qi4',
        'hakos-baelz-mhwdztx7wg4' => 'MHWDzTx7wG4',
        'hakos-baelz-mqbu8cbxpii' => 'mQbU8cbxpiI',
        'hakos-baelz-nk2hmloeh5e' => 'nK2HMLoeh5E',
        'hakos-baelz-nl8o6nh1ue0' => 'NL8O6nH1UE0',
        'hakos-baelz-o9gknh03xy0' => 'O9GknH03Xy0',
        'hakos-baelz-oizsay7tmjg' => 'oiZSaY7Tmjg',
        'hakos-baelz-ojmrnl2-gdm' => 'OJmrnl2_gDM',
        'hakos-baelz-oxtdm6nfywm' => 'OxTDM6NFyWM',
        'hakos-baelz-p9-obck0olg' => 'p9_oBCK0olg',
        'hakos-baelz-pnvlawjy9e' => '_pnvLAWjY9E',
        'hakos-baelz-qhlhvfra3ec' => 'qHLHVfRA3ec',
        'hakos-baelz-qhqh19zjr3g' => 'qhQh19zJR3g',
        'hakos-baelz-r-vkvn0shv8' => 'r-vkvN0sHv8',
        'hakos-baelz-raifm0z-4hc' => 'raiFM0z-4hc',
        'hakos-baelz-rdoj2hs-xsy' => 'rDoJ2hs-XsY',
        'hakos-baelz-ry1gkf4jmls' => 'RY1GkF4jMls',
        'hakos-baelz-t55prm9mywi' => 'T55pRm9mYwI',
        'hakos-baelz-tylsoawq8uo' => 'TylsOaWq8Uo',
        'hakos-baelz-ufk-j0se14a' => 'UfK-j0sE14A',
        'hakos-baelz-ukmae2isbng' => 'uKmAe2isbNg',
        'hakos-baelz-us7gb6g7obg' => 'uS7Gb6g7obg',
        'hakos-baelz-uwg-r02c4mm' => 'uWg-R02c4mM',
        'hakos-baelz-v9q6v2q-jec' => 'V9Q6V2q-jEc',
        'hakos-baelz-w8vzo9ze2-i' => 'W8VzO9ZE2-I',
        'hakos-baelz-xencynrd4q' => '_XENcYnRd4Q',
        'irys-1mzckrutkco' => '1MzCkrUtKCo',
        'irys-2am82icrfio' => '2aM82icRfIo',
        'irys-7tetcpqe8dw' => '7tetcpqE8Dw',
        'irys-ahpy6u7zufi' => 'ahPy6U7ZufI',
        'irys-aimkm0jnp-m' => 'AimKm0JNP_M',
        'irys-cixv9ttrkm' => '_CIxv9TtRKM',
        'irys-jkbqklqnvm' => '_jkBQKlQNVM',
        'koseki-bijou-4rj-oepsfuk' => '4Rj_OepSfuk',
        'koseki-bijou-4yzmhwkdoik' => '4YzmhWkDOIk',
        'koseki-bijou-67hh4egah8a' => '67hH4EGaH8A',
        'koseki-bijou-7g3xuapdxyw' => '7g3xUaPdxyw',
        'koseki-bijou-7x6mkwffeog' => '7X6MkWFFEOg',
        'koseki-bijou-8feaewsufsa' => '8FEAewSufsA',
        'koseki-bijou-8wdmqv6pprs' => '8WdMQv6pPrs',
        'koseki-bijou-9kz4gqchv5e' => '9Kz4GqChV5E',
        'koseki-bijou-a-i-r0bgjme' => 'A_I_r0bgjmE',
        'koseki-bijou-aeo0efhtniu' => 'aeO0EFHTnIU',
        'koseki-bijou-af8hvrq0itg' => 'aF8Hvrq0iTg',
        'koseki-bijou-ahgrt2gr5pc' => 'AhGrt2gr5pc',
        'koseki-bijou-ahtjb-jbsp0' => 'AHTjB_jbsp0',
        'koseki-bijou-aomckvmdily' => 'aomckVmDiLY',
        'koseki-bijou-bcwohwah4dm' => 'bCWOhWAh4dM',
        'koseki-bijou-bl75k5smpnu' => 'Bl75K5sMpnU',
        'koseki-bijou-bu-mwz-f5b4' => 'bU_MwZ-f5B4',
        'koseki-bijou-c6kmnhsopgm' => 'C6kmnHsopgM',
        'koseki-bijou-cpvx1czeze0' => 'cPVX1CZEzE0',
        'koseki-bijou-crcbp49whks' => 'cRcbP49Whks',
        'koseki-bijou-csbuvrlz-as' => 'csbuvrlz_As',
        'koseki-bijou-cv2x0b1t5h4' => 'CV2X0B1T5h4',
        'koseki-bijou-cxbaonnldka' => 'cXbaONnlDKA',
        'koseki-bijou-dlp0zy48or8' => 'Dlp0zY48or8',
        'koseki-bijou-dqlzjs8yv-o' => 'dqlZJS8Yv_o',
        'koseki-bijou-eluicmnjf6y' => 'ELUiCMNJf6Y',
        'koseki-bijou-fhtas9ahym0' => 'fhTaS9ahYM0',
        'koseki-bijou-fqj1rsceqpu' => 'Fqj1rscEqPU',
        'koseki-bijou-frtbngmrucs' => 'FrTbNGMrUcs',
        'koseki-bijou-ftnv99tmldq' => 'ftNV99TmlDQ',
        'koseki-bijou-gmzkanfyxuo' => 'GmzKanFYXUo',
        'koseki-bijou-gu0igbnj-3u' => 'gU0IGbnJ_3U',
        'koseki-bijou-gwdl-rvbdqq' => 'GWDL-rVBdQQ',
        'koseki-bijou-gxbhq88u6re' => 'GxbHQ88U6rE',
        'koseki-bijou-h4kgapdnsxu' => 'h4kgapdnsXU',
        'mori-calliope-3rvbbtwvcpo' => '3RvBBtwVcpo',
        'mori-calliope-3x7tifpplhi' => '3X7TifppLhI',
        'mori-calliope-41iithtg8ho' => '41iitHtG8ho',
        'mori-calliope-55um7ubyfmw' => '55UM7ubYFmw',
        'mori-calliope-5baoyp1eboi' => '5BaOYp1EBOI',
        'mori-calliope-5nbnv0rmwam' => '5NBnV0rmWaM',
        'mori-calliope-5opio0ovuci' => '5opIO0oVuCI',
        'mori-calliope-6bhqajsimha' => '6BhqaJSimhA',
        'mori-calliope-6ujokpcrljo' => '6UJOkPcRLjo',
        'mori-calliope-6yexplzooyk' => '6yEXpLzoOYk',
        'mori-calliope-7y8yakabzzw' => '7y8yAKaBzZw',
        'mori-calliope-8d-eck4-qjm' => '8D_eCK4_qjM',
        'mori-calliope-8em2extzsa4' => '8em2EXtzsA4',
        'mori-calliope-8glrhmr3-zm' => '8gLrhMR3_zM',
        'mori-calliope-8twc4ynm4vm' => '8TwC4ynM4VM',
        'mori-calliope-8w-tmvs6sza' => '8W-Tmvs6szA',
        'mori-calliope-90buqxfzwne' => '90bUqxfzwnE',
        'mori-calliope-9il8hxwkqao' => '9il8hxwkqAo',
        'mori-calliope-9wd5spuiveo' => '9Wd5SPuivEo',
        'mori-calliope-a-dlocnmmng' => 'A_dlocNMmNg',
        'mori-calliope-a1ycuqkbh5w' => 'a1YcUQKbh5w',
        'mori-calliope-a6zfulxmi1e' => 'a6zfulXmi1E',
        'mori-calliope-a9zdqultvpo' => 'A9zdqulTvPo',
        'mori-calliope-aghshtaem7a' => 'AgHsHtAeM7A',
        'mori-calliope-aiyfdpckfm8' => 'AiYFdpcKfm8',
        'mori-calliope-b7mkoooshik' => 'b7mkOOoshik',
        'mori-calliope-bfuebp3xk4o' => 'bfUEbp3xk4o',
        'mori-calliope-bn3o2elkwqg' => 'BN3O2ELkwqg',
        'mori-calliope-bpc0zrneks0' => 'bPC0ZRNEKS0',
        'mori-calliope-bsulb-2xtj8' => 'bsuLB-2xTj8',
        'mori-calliope-bv1aqtrxrpe' => 'bV1AQtrXRPE',
        'mori-calliope-bw3mizysgus' => 'bw3mizysGUs',
        'mori-calliope-c3yjgwm15yi' => 'c3YJGwm15yI',
        'mori-calliope-cbfslgj6saw' => 'cbfSlGJ6sAw',
        'mori-calliope-cfisetevyq4' => 'cFISEtevYQ4',
        'mori-calliope-ch4qlzharty' => 'Ch4qLZhARtY',
        'mori-calliope-cncawbhbz2w' => 'CNcawBhbZ2w',
        'mori-calliope-cpfwdc89uqq' => 'CPFWdc89uQQ',
        'mori-calliope-ctr0c6f3gcu' => 'cTR0C6f3gCU',
        'mori-calliope-ctxyxwdnvhe' => 'ctxYXWdnVhE',
        'mori-calliope-cw-ycnkwuja' => 'cW_YcnKWujA',
        'mori-calliope-d4o46ocxp04' => 'D4O46OcXp04',
        'mori-calliope-d9tfqrnrt7c' => 'D9TfqrnrT7c',
        'mori-calliope-dai6qcba-sw' => 'dAI6QCba_Sw',
        'mori-calliope-de0ei7l4sty' => 'dE0Ei7l4sTY',
        'mori-calliope-dge2t08uqrw' => 'dGe2t08uqRw',
        'mori-calliope-dnccgfzg1t4' => 'dnCcGfzG1t4',
        'mori-calliope-dtvgfqtjfd8' => 'dtvGfQtJFD8',
        'mori-calliope-dy5vthfehw8' => 'DY5VThfehW8',
        'mori-calliope-e2jpwfnv658' => 'e2jpwFNv658',
        'mori-calliope-eaidvnyhz-a' => 'EAIdvnyhZ-A',
        'mori-calliope-eapzopyf7km' => 'eAPZOPYf7kM',
        'mori-calliope-ear-ngty9vi' => 'eAr-NGty9vI',
        'mori-calliope-eatmzc1n3vm' => 'EatMZc1N3VM',
        'mori-calliope-ednos5qfauw' => 'eDNOS5qFaUw',
        'mori-calliope-edttfiy-myo' => 'edTtFIy-Myo',
        'mori-calliope-ee91zwyi6rm' => 'eE91ZWYi6rM',
        'mori-calliope-ef3mhzz5fay' => 'ef3mhzZ5FaY',
        'mori-calliope-eh51mafpceq' => 'EH51mAFpcEQ',
        'mori-calliope-ehxpn-ve0ek' => 'ehXpN_vE0Ek',
        'mori-calliope-emx3qo5jo8i' => 'Emx3QO5jo8I',
        'mori-calliope-ep5ed7gzwjg' => 'Ep5ed7GZWJg',
        'mori-calliope-esquz9vpc6u' => 'eSQuz9vPC6U',
        'mori-calliope-exclue-2me' => 'eXcLUe--2mE',
        'mori-calliope-f-nv-hpwad8' => 'F_nv-hpwaD8',
        'mori-calliope-f6p-uuxqsyi' => 'F6p_uuXQsYI',
        'mori-calliope-fgakxtzdtvo' => 'fgakXTZdtvo',
        'mori-calliope-fk0na51slg4' => 'FK0NA51slg4',
        'mori-calliope-fkceeof2z68' => 'fKceEOf2Z68',
        'mori-calliope-fkg-xbhjrnm' => 'fKg_XbhjrNM',
        'mori-calliope-fp0-uwp4qzk' => 'FP0_UwP4QZk',
        'mori-calliope-fzojaowe4tu' => 'FZoJaOWe4TU',
        'mori-calliope-g9ktw9kwgfo' => 'g9KTW9kWGFo',
        'mori-calliope-gdbfpmc8sq0' => 'gDBfpMc8SQ0',
        'mori-calliope-gdezrnockqi' => 'gDeZRNockqI',
        'mori-calliope-gdqadle99bm' => 'GDQaDlE99bM',
        'mori-calliope-gdwmumobeve' => 'GDWmumObEVE',
        'mori-calliope-ge8glwydg1g' => 'gE8GlwYDg1g',
        'mori-calliope-gekgtyjrvum' => 'gEKGTYJRVUM',
        'mori-calliope-gkh4u-zuice' => 'gkH4u_ZUICE',
        'mori-calliope-gkl9xv2vykm' => 'gKL9xv2VykM',
        'mori-calliope-gkv1yn9k4ii' => 'GKv1yn9k4II',
        'mori-calliope-gpundxmiq-0' => 'gpuNdXMiq_0',
        'mori-calliope-gqivcyimmgw' => 'GQIvCyiMmgw',
        'mori-calliope-gsqt3liytvi' => 'gSqt3LiytVI',
        'mori-calliope-guz-ui7uriw' => 'guZ_UI7UrIw',
        'mori-calliope-gvecvzsdmpi' => 'GVecVZSDmPI',
        'mori-calliope-gvpk5vjcg18' => 'GvPK5vJCg18',
        'mori-calliope-gwl6p9ncrfy' => 'gWL6p9NcRFY',
        'mori-calliope-gyesfr1y-ci' => 'gYEsfr1Y-CI',
        'mori-calliope-gyklcjuz0sa' => 'gYKLcjUz0sA',
        'mori-calliope-h6lcl8ka4e4' => 'H6lCL8ka4e4',
        'mori-calliope-hg19ip9zpdm' => 'hG19Ip9zpDM',
        'mori-calliope-hh44ld-wirc' => 'HH44Ld-wirc',
        'mori-calliope-hhjr6-yozzm' => 'hhJR6-YozZM',
        'mori-calliope-hhshf1oaph8' => 'hHShF1OAph8',
        'mori-calliope-hytblf-5ei' => '_HYTbLF_5eI',
        'mori-calliope-ihevdmazaus' => 'iHEvDMazAUs',
        'nerissa-ravencroft-0aqld4b2-lw' => '0aQLD4B2_lw',
        'nerissa-ravencroft-0zf1k50ffww' => '0ZF1K50ffww',
        'nerissa-ravencroft-1bjqxvo51lc' => '1BjQxvo51Lc',
        'nerissa-ravencroft-1cdloxtgqze' => '1CdlOxTgqzE',
        'nerissa-ravencroft-3kexcbgn9fa' => '3kExcBGN9fA',
        'nerissa-ravencroft-6cl5ijoybzi' => '6CL5ijOYbZI',
        'nerissa-ravencroft-6zjmouqomni' => '6ZjMOuQomNI',
        'nerissa-ravencroft-7w0wjmtsioq' => '7W0wJMTsioQ',
        'nerissa-ravencroft-8bvrrv1wszg' => '8BvRrV1WSzg',
        'nerissa-ravencroft-8st4d5gbsbm' => '8ST4D5gbsbM',
        'nerissa-ravencroft-8wpwqj0-bga' => '8wpwqJ0_BGA',
        'nerissa-ravencroft-9onta2ek2jw' => '9oNtA2ek2jw',
        'nerissa-ravencroft-9ysuhwyyges' => '9YsuHwyYGes',
        'nerissa-ravencroft-a5qch0tmuri' => 'a5QCh0tmUrI',
        'nerissa-ravencroft-aad3qcumnrw' => 'AAD3QCumnrw',
        'nerissa-ravencroft-bil3atcuaqg' => 'bil3aTCUaqg',
        'nerissa-ravencroft-bnzeziu-rms' => 'BNzEziu-rms',
        'nerissa-ravencroft-br9upuip3-m' => 'BR9uPUIP3-M',
        'nerissa-ravencroft-c7vloo2l-5u' => 'c7VLOo2L_5U',
        'nerissa-ravencroft-ceo2js-k97o' => 'ceo2JS-K97o',
        'nerissa-ravencroft-d-wpl5sw1n0' => 'd_wpL5sw1n0',
        'nerissa-ravencroft-dr9-1r1-ima' => 'dR9_1R1_imA',
        'nerissa-ravencroft-dympgsmv0to' => 'DYmPgSmv0to',
        'nerissa-ravencroft-e05jtteiak8' => 'e05JtteiAk8',
        'nerissa-ravencroft-eg9te3v7lfa' => 'eG9tE3v7lfA',
        'nerissa-ravencroft-etz38heocrg' => 'eTZ38hEOCrg',
        'nerissa-ravencroft-fll7e1-rpgo' => 'FLL7e1-RPGo',
        'nerissa-ravencroft-fus-9d-vy1y' => 'FUs_9d-VY1Y',
        'nerissa-ravencroft-fxp0zodeoxk' => 'fxP0ZODEOXk',
        'nerissa-ravencroft-g64bthuip4s' => 'G64BThUip4s',
        'nerissa-ravencroft-g8rkkaswfrc' => 'g8RKKaswfrc',
        'nerissa-ravencroft-ge6sbkiiju4' => 'gE6SbKIIjU4',
        'nerissa-ravencroft-geiuo3ysxlm' => 'GeiuO3ysXlM',
        'nerissa-ravencroft-gfghblkgsko' => 'GFGhBlKGsKo',
        'nerissa-ravencroft-glbotlx6f1k' => 'GlBoTlx6f1k',
        'nerissa-ravencroft-gqipoezzrhq' => 'GQIPoEZZrHQ',
        'nerissa-ravencroft-grqkf-pauce' => 'grqKF_paUcE',
        'nerissa-ravencroft-gu1phsulydi' => 'GU1PhsuLYDI',
        'nerissa-ravencroft-gyg3rx9-d68' => 'gYg3rX9-d68',
        'nerissa-ravencroft-h-6e-8bwzku' => 'H_6e-8bwzKU',
        'nerissa-ravencroft-h8m1wqds0pq' => 'H8M1wQdS0PQ',
        'nerissa-ravencroft-he8eql-n8k0' => 'He8eQL-N8k0',
        'nerissa-ravencroft-mthzirqibs' => '_mThZIRqIBs',
        'nerissa-ravencroft-y8oeeizrxw' => '_y8oEEIZRxw',
        'ninomae-inanis-1gmk7w-eak' => '_1Gmk7w-Eak',
        'ninomae-inanis-5xnvhzlzi80' => '5xNVHzLzi80',
        'ninomae-inanis-7sbwn9k-njq' => '7SbwN9k_NjQ',
        'ninomae-inanis-97uywpg3tvi' => '97UywpG3tVI',
        'ninomae-inanis-a2wqxjxdur8' => 'A2wqxjxDur8',
        'ninomae-inanis-bogwjtpdetw' => 'bogWJtpDetw',
        'ninomae-inanis-bqk1ywhtto8' => 'bQK1ywHTTo8',
        'ninomae-inanis-bra48azpoei' => 'BRA48AzPOEI',
        'ninomae-inanis-bzs0zwecqny' => 'BZS0zwEcQnY',
        'ninomae-inanis-cnyvdsrykbo' => 'cNYVDSrykbo',
        'ninomae-inanis-dt1cserjshw' => 'DT1cSErJshw',
        'ninomae-inanis-ehpxi7khhb0' => 'EHpxi7khHb0',
        'ninomae-inanis-ejerbjql8o4' => 'eJERBJql8O4',
        'ninomae-inanis-ekwigiypcdi' => 'EkwigIYpcdI',
        'ninomae-inanis-evcs5zsx54a' => 'EVcs5zsx54A',
        'ninomae-inanis-fclapwnkkhi' => 'FClApWNKkHI',
        'ninomae-inanis-fmddzj5y-yw' => 'FmdDZj5y-Yw',
        'ninomae-inanis-gckpkp41elu' => 'gCKPKp41eLU',
        'ninomae-inanis-gger4u32fuo' => 'gger4U32fUo',
        'ninomae-inanis-gqogk9ydcey' => 'gQoGK9YDcEY',
        'ninomae-inanis-grsdkhbxbja' => 'grSdKHBXbJA',
        'ninomae-inanis-gwlucen4bc' => '_GWlUcen4Bc',
        'ninomae-inanis-h-mudcirlpq' => 'h_MUDciRLpQ',
        'ninomae-inanis-hcbxu93bnoi' => 'HCBXU93bnoI',
        'ninomae-inanis-hhr54fmcgeq' => 'HHr54fmCGEQ',
        'ouro-kronii-azidaffgu3y' => 'AZiDaFfgU3Y',
        'raora-panthera-6vhlzvwnwm8' => '6VhLzvwNwm8',
        'raora-panthera-76ieuznz-py' => '76ieUZnZ_pY',
        'raora-panthera-7prppexcarq' => '7PRppexCARQ',
        'raora-panthera-8y5guzjnxt4' => '8Y5guZjnXt4',
        'raora-panthera-9cq7ugh5swy' => '9cQ7uGh5SWY',
        'raora-panthera-9keaf0ze89y' => '9KEaF0ze89Y',
        'raora-panthera-9pqkkpm5tsm' => '9PqKKpm5tSM',
        'raora-panthera-9xylf78j8jk' => '9xYlF78J8jk',
        'raora-panthera-bjjpnatufku' => 'BJjpnATUFkU',
        'raora-panthera-bm7vemk-vqy' => 'BM7veMK_vqY',
        'raora-panthera-bn-anvxpfi' => 'BN__anvXpFI',
        'raora-panthera-bnzxyfru-iw' => 'bnZXYFRU-Iw',
        'raora-panthera-cshjgckvgns' => 'cSHjgCKvGNs',
        'raora-panthera-ctowvxa7qeo' => 'CtOwvXA7QEo',
        'raora-panthera-ctpt9rjsjrc' => 'CTpt9rJSJrc',
        'raora-panthera-dylxighps7k' => 'DylxighPs7k',
        'raora-panthera-dypo0joctte' => 'DYPo0jOcTTE',
        'raora-panthera-eaa8mza1gtk' => 'EAA8mZa1gTk',
        'raora-panthera-eatdpvjlync' => 'eaTdPvJLYnc',
        'raora-panthera-eoip7g2zayc' => 'EoIp7g2zaYc',
        'raora-panthera-f-nfn-m3-k4' => 'F_NfN-M3_k4',
        'raora-panthera-f7bffaebggk' => 'F7BFFaEBGgk',
        'raora-panthera-fdsaakcxjxo' => 'fdSaaKCXJXo',
        'raora-panthera-ft-sxgqd8xa' => 'fT_sXGqD8XA',
        'raora-panthera-gou89o6czmy' => 'Gou89O6CzmY',
        'raora-panthera-gvrqznbbwwc' => 'GvRqZnBBWwc',
        'raora-panthera-lkbcecjyzi' => '_LkbcEcJYzI',
        'raora-panthera-qmpfwgfzei4' => 'QmpfwGfZEi4',
        'raora-panthera-snzwxipjavk' => 'SnZwxiPjAvk',
        'raora-panthera-vi6d2bn1-x0' => 'vi6D2Bn1-x0',
        'shiori-novella-8bwv3rqaxbc' => '8bwV3rQAXBc',
        'shiori-novella-9g4wxckmn1o' => '9g4wXCkMn1o',
        'shiori-novella-bc75oycixfu' => 'Bc75OYcIXFU',
        'shiori-novella-beoa7f3ev9o' => 'beOA7f3EV9o',
        'shiori-novella-biixb1688cc' => 'biIXB1688Cc',
        'shiori-novella-cm22kvomr4m' => 'Cm22kvoMr4M',
        'shiori-novella-cq7-bfaz23q' => 'CQ7-bfAZ23Q',
        'shiori-novella-dvobsw4e-no' => 'dvOBSw4e-No',
        'shiori-novella-dzzcmnnwt-o' => 'DZZcMnnwT-o',
        'shiori-novella-ehbtci8o8na' => 'ehbTci8o8NA',
        'shiori-novella-eowjua2nt5o' => 'EowJuA2nT5o',
        'shiori-novella-gc0hodo2iyu' => 'Gc0hODO2iyU',
        'shiori-novella-goewwn5dqn4' => 'goEWWN5dqn4',
        'shiori-novella-h0wwiwrszbg' => 'H0wwIWrSzbg',
        'shiori-novella-pkbaygwyqo' => '_PkbayGWyQo',
        'takanashi-kiara-0bkzfhro7ie' => '0BKZFHro7iE',
        'takanashi-kiara-0j2jvbrigq4' => '0J2jvbRigq4',
        'takanashi-kiara-0o1bqn-bwas' => '0O1bQn-BwAs',
        'takanashi-kiara-2mkdfju9p6i' => '2mkDFju9p6I',
        'takanashi-kiara-48gomtkgkdw' => '48goMtKgKdw',
        'takanashi-kiara-6-so-h-s-je' => '6-so_H-s_JE',
        'takanashi-kiara-6auvtbfcgmk' => '6AuVTbFcGMk',
        'takanashi-kiara-6jqa0riqfym' => '6Jqa0riQFYM',
        'takanashi-kiara-6v6pbfcq0h0' => '6V6pBFCq0h0',
        'takanashi-kiara-7g0f7ky-9oc' => '7G0f7KY_9oc',
        'takanashi-kiara-7lggbuemujq' => '7LGgBUemuJQ',
        'takanashi-kiara-81fm-thsfys' => '81fm_ThsFys',
        'takanashi-kiara-8ngkartcnww' => '8ngKArtcNWw',
        'takanashi-kiara-9a5yvloex-e' => '9a5YVLoEX-E',
        'takanashi-kiara-9bxrgejmxng' => '9BXrgEjMXNg',
        'takanashi-kiara-aq-ddi9km-k' => 'aQ-DDi9kM_k',
        'takanashi-kiara-avv7m-ncvxs' => 'Avv7M-NcVxs',
        'takanashi-kiara-awdnuy0xs3u' => 'awDNuy0xS3U',
        'takanashi-kiara-ayqqtwnfdjk' => 'ayqQTwnfDjk',
        'takanashi-kiara-b4fqsu-khz8' => 'B4fqSU-kHZ8',
        'takanashi-kiara-bdfcfosmm3e' => 'bDFcfosMm3E',
        'takanashi-kiara-bh86idwjzr8' => 'bh86IDwjZR8',
        'takanashi-kiara-bleola-kncw' => 'BLeOLA-KNcw',
        'takanashi-kiara-bo3b-txdtai' => 'bo3b-TxDtaI',
        'takanashi-kiara-bz5lrwdtijo' => 'bz5LRWDTIjo',
        'takanashi-kiara-c747jyku6eo' => 'c747jYku6Eo',
        'takanashi-kiara-cr-bnhyyinc' => 'CR_BNhYyiNc',
        'takanashi-kiara-crb2b4roile' => 'cRB2B4RoiLE',
        'takanashi-kiara-cs1qwovwg-g' => 'cS1qWOVWg-g',
        'takanashi-kiara-cvjefdjefus' => 'cVJefDjefUs',
        'takanashi-kiara-d46s1awpwgk' => 'd46S1AwPwGk',
        'takanashi-kiara-d8let79s2yy' => 'D8LEt79s2yY',
        'takanashi-kiara-dclb0gvtgpw' => 'dCLb0gvTgPw',
        'takanashi-kiara-dcwtpeq4zzo' => 'dcWtpeQ4zzo',
        'takanashi-kiara-dilgbmot7og' => 'dIlgbmoT7og',
        'takanashi-kiara-e7ulwgmesuy' => 'E7ULWGMESuY',
        'takanashi-kiara-eqis6hkx6ey' => 'EQIS6hkX6EY',
        'takanashi-kiara-fals0ptttjq' => 'FALS0pTTTJQ',
        'takanashi-kiara-fjstgubqlo0' => 'FjsTGuBQlO0',
        'takanashi-kiara-fotqteimvya' => 'fotqTEImvyA',
        'takanashi-kiara-fvf-cstcpvi' => 'FvF_CstCpvI',
        'takanashi-kiara-fxy-tmka00y' => 'FXy_tmka00Y',
        'takanashi-kiara-g3zakmffilm' => 'G3zAKMFfilM',
        'takanashi-kiara-g7ip2zbvbpu' => 'g7IP2ZBVbPU',
        'takanashi-kiara-g9sc-rnf-ve' => 'G9Sc_RNF-VE',
        'takanashi-kiara-gkopn0p21f8' => 'gkOPn0P21F8',
        'takanashi-kiara-gnuhkxe3ces' => 'gnuHKxe3Ces',
        'takanashi-kiara-go-xuk1yksi' => 'gO_Xuk1yksI',
        'takanashi-kiara-gqw8mdsewkc' => 'gQw8MDsewkc',
        'takanashi-kiara-gwkdjz8nfta' => 'gWKDjZ8NFtA',
        'takanashi-kiara-h9wsj654iti' => 'h9WsJ654ItI',
        'takanashi-kiara-ww5p3u3k8e' => '_wW5p3u3k8E',
    ];

    // Owner-approved immutable scope. Only the dedicated signed release
    // registry can shrink this set; ordinary article data cannot grant access.
    private const CAMPAIGN_PUBLIC_KEY_B64 = 'LS0tLS1CRUdJTiBQVUJMSUMgS0VZLS0tLS0KTUlJQm9qQU5CZ2txaGtpRzl3MEJBUUVGQUFPQ0FZOEFNSUlCaWdLQ0FZRUFwaENvb2lBTWZmYWkvQlJXa0FqbgpPdEZvYW1EYTI5N2d5ZkNXUlF5RGQyOWlEc3h6dkdnbll3ODlhSm82UVNNZ3NydTl0akhNcDUvNkRBaDJIRVpTCnpud1hOWUFGMXd6SkJHQitvM0g5REF4R3ZrSzJRaVkra3A0LzR0Sk1qb3p1czc2TE9Ud0s2OG5rWWxSSUpJQmsKbFVmOGVpV1NLM0dWd21aNlBobWdaUEJXN3d0eWNuMFlFb0V2VmZ5R0F0OS9URkF3TWdZZVJTdDJia3JTTjB6UwpWNFZBV2N2TWNuMy9jaVpwN3JNZUNUdU12eUZ2NWxsdks4YkNmc3gySUhpd25kbklQaFlWTGQ1UUxESGZESE5nCkRsbDdVd1VVZ2hWOXA3a3U3L3o2RVdSbFNubk1SZUJqUC8zS2x4ZW9qbUkzNk8xclcySG9vYUs4Qk1hcWFyUi8KV2VhZ21qckdDaGZHRmhTMXR4VUsvam9EcTNLelpiaThRRGhtenVsQTFjS2I5bHN4MFRTektidHVySEc5UEhaQQpGb0JCdHR2RmxNZlFsbUdDTE9KRGgrb3Nlc0tCc3FHUHpBKzNDU0dIOURaQ0RWOU9ZK0ZCbnc3ZVFIeVIrLzFZCkZNdndOZ0VwaHFBMnNUMEtreHdPM0dqMnZUTE9DUHBmTGNBaHQ4aHRob3RQQWdNQkFBRT0KLS0tLS1FTkQgUFVCTElDIEtFWS0tLS0tCg==';
    private const CAMPAIGN_SCOPE = '4b16d7c0ee9ac93d568b53e2f7f82ea143f319f2636b72f4b3ea33e505bbbb46';
    private const CAMPAIGN_SCHEMA = 'holoscope-ja-campaign-grants-v1';
    private const CAMPAIGN_FILE = 'emergency-ja-verified.json';
    private static ?string $releaseRoot = null;
    private static ?array $effective = null;
    private static ?array $effectiveIds = null;
    private static ?array $effectiveFoldedIds = null;

    public static function setReleaseRoot(string $root): void
    {
        self::$releaseRoot = $root;
        self::$effective = null;
        self::$effectiveIds = null;
        self::$effectiveFoldedIds = null;
    }

    private static function keysAre(array $value, array $expected): bool
    {
        $keys = array_keys($value);
        sort($keys, SORT_STRING);
        sort($expected, SORT_STRING);
        return $keys === $expected;
    }

    /** Fail closed on absent, unsigned, invalid, or drifted release data. */
    private static function effectiveHolds(): array
    {
        if (self::$effective !== null) {
            return self::$effective;
        }
        self::$effective = self::STREAMS;
        $root = self::$releaseRoot;
        if (!is_string($root) || !function_exists('openssl_verify') ||
            preg_match('/^20\d{6}-\d{6}-auto-\d+$/D', basename($root)) !== 1) {
            return self::$effective;
        }
        $path = $root . '/' . self::CAMPAIGN_FILE;
        if (!is_file($path) || is_link($path) || filesize($path) > 524288) {
            return self::$effective;
        }
        try {
            $raw = file_get_contents($path);
            $manifest = json_decode(file_get_contents($root . '/release-manifest.json'), true, 32, JSON_THROW_ON_ERROR);
            if (($manifest['releaseId'] ?? null) !== basename($root) || !is_string($raw)) {
                return self::$effective;
            }
            $listed = array_values(array_filter($manifest['files'] ?? [], static fn($row): bool =>
                is_array($row) && ($row['path'] ?? null) === self::CAMPAIGN_FILE));
            if (count($listed) !== 1 || ($listed[0]['sha256'] ?? null) !== hash('sha256', $raw)) {
                return self::$effective;
            }
            $envelope = json_decode($raw, true, 32, JSON_THROW_ON_ERROR);
            if (!is_array($envelope) || !self::keysAre($envelope, ['payload','signature']) ||
                !is_string($envelope['payload']) || !is_string($envelope['signature'])) {
                return self::$effective;
            }
            $body = base64_decode($envelope['payload'], true);
            $sig = base64_decode($envelope['signature'], true);
            $pem = base64_decode(self::CAMPAIGN_PUBLIC_KEY_B64, true);
            if ($body === false || $sig === false || $pem === false ||
                openssl_verify($body, $sig, $pem, OPENSSL_ALGO_SHA256) !== 1) {
                return self::$effective;
            }
            $data = json_decode($body, true, 32, JSON_THROW_ON_ERROR);
            if (!is_array($data) || !self::keysAre($data, ['schema','scope','grants','finished']) ||
                $data['schema'] !== self::CAMPAIGN_SCHEMA || $data['scope'] !== self::CAMPAIGN_SCOPE ||
                !is_bool($data['finished']) || !is_array($data['grants']) ||
                count($data['grants']) > count(self::STREAMS) ||
                ($data['finished'] && count($data['grants']) !== count(self::STREAMS))) {
                return self::$effective;
            }
            $remaining = self::STREAMS;
            foreach ($data['grants'] as $slug => $grant) {
                if (!is_string($slug) || !isset(self::STREAMS[$slug]) || !is_array($grant) ||
                    !self::keysAre($grant, ['video_id','packet_sha256','export_sha256','proof_release']) ||
                    $grant['video_id'] !== self::STREAMS[$slug] ||
                    !is_string($grant['packet_sha256']) || preg_match('/^[a-f0-9]{64}$/D', $grant['packet_sha256']) !== 1 ||
                    !is_string($grant['export_sha256']) || preg_match('/^[a-f0-9]{64}$/D', $grant['export_sha256']) !== 1 ||
                    !is_string($grant['proof_release']) || preg_match('/^20\d{6}-\d{6}-auto-\d+$/D', $grant['proof_release']) !== 1) {
                    return self::$effective;
                }
                if (!$data['finished']) {
                    $file = $root . '/streams/' . $slug . '.json';
                    if (!is_file($file) || is_link($file) || hash_file('sha256', $file) !== $grant['export_sha256']) {
                        return self::$effective;
                    }
                    $article = json_decode(file_get_contents($file), true, 32, JSON_THROW_ON_ERROR);
                    if (($article['videoId'] ?? null) !== $grant['video_id'] ||
                        ($article['slug'] ?? null) !== $slug || ($article['publicationStatus'] ?? null) !== 'published') {
                        return self::$effective;
                    }
                }
                unset($remaining[$slug]);
            }
            self::$effective = $remaining;
        } catch (\Throwable $e) {
            // No exception can turn a held article into a public article.
        }
        return self::$effective;
    }

    public static function has(string $slug): bool
    {
        return isset(self::effectiveHolds()[strtolower($slug)]);
    }

    public static function holdsPath(string $path): bool
    {
        $decoded = rawurldecode($path);
        return preg_match('~^/streams/([^/]+)/?$~iD', $decoded, $matches) === 1
            && self::has($matches[1]);
    }

    private static function holdsUrl(string $url): bool
    {
        $path = parse_url($url, PHP_URL_PATH);
        return is_string($path) && preg_match('~(?:^|/)streams/([^/]+)/?$~iD', $path, $match) === 1
            && self::has($match[1]);
    }

    /** @param array<string,mixed> $card */
    public static function holdsCard(array $card): bool
    {
        $ids = self::$effectiveIds ??= array_fill_keys(array_values(self::effectiveHolds()), true);
        return (is_string($card['slug'] ?? null) && self::has($card['slug']))
            || (is_string($card['videoId'] ?? null) && isset($ids[$card['videoId']]))
            || (is_string($card['uid'] ?? null) && str_starts_with($card['uid'], 'str_')
                && isset(self::foldedIds()[substr($card['uid'], 4)]))
            || (is_string($card['url'] ?? null) && self::holdsUrl($card['url']));
    }

    /** @return array<string,true> */
    private static function foldedIds(): array
    {
        return self::$effectiveFoldedIds ??= array_fill_keys(array_map('strtolower', array_values(self::effectiveHolds())), true);
    }

    /** @param array<string,mixed> $document @return array<string,mixed> */
    public static function filterDocument(array $document): array
    {
        foreach ($document as $key => $value) {
            if (!is_array($value)) {
                continue;
            }
            if (!array_is_list($value)) {
                $document[$key] = self::filterDocument($value);
                continue;
            }
            $kept = [];
            foreach ($value as $row) {
                if (!is_array($row) || !self::holdsCard($row)) {
                    $kept[] = is_array($row) ? self::filterDocument($row) : $row;
                }
            }
            if ($key === 'items' && count($kept) !== count($value) && ($document['count'] ?? null) === count($value)) {
                $document['count'] = count($kept);
            }
            $document[$key] = $kept;
        }
        return $document;
    }

    public static function sidecar(string $path, string $releaseRoot, bool $head): ?Response
    {
        $relative = ltrim($path, '/');
        if (preg_match('~^(?:sitemap\.xml|sitemaps/(?:articles|members|static|streams|topics)\.xml|feeds/(?:all|articles|streams)\.xml)$~D', $relative) !== 1) {
            return null;
        }
        $raw = @file_get_contents($releaseRoot . '/' . $relative);
        if (!is_string($raw)) {
            return new Response('', 404, ['Cache-Control' => 'no-store']);
        }
        $xml = preg_replace_callback('~<(item|url)(?:\s[^>]*)?>.*?</\1>~s', static function (array $match): string {
            if (preg_match('~<(?:link|loc)>\s*(.*?)\s*</(?:link|loc)>~s', $match[0], $url) === 1
                && self::holdsUrl(html_entity_decode($url[1], ENT_QUOTES | ENT_XML1, 'UTF-8'))) {
                return '';
            }
            return $match[0];
        }, $raw);
        if (!is_string($xml)) {
            return new Response('', 503, ['Cache-Control' => 'no-store']);
        }
        return new Response($head ? '' : $xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
