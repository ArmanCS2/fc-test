<?php
echo $this->FCTranslate->setting();

$this->set('title_for_layout', __('Settings'));
//START_CSS_MINI
$this->Html->css("/libs/jalalijscalendar/skins/calendar-green", array("inline"=>false));
$this->Html->css("component/tabContentBuilder", array("inline"=>false));
$this->Html->css("game/setting", array("inline"=>false));
//END_CSS_MINI

//START_MINI
$this->Html->script("jalali", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/jalalijscalendar/calendar", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/jalalijscalendar/calendar-setup", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/jalalijscalendar/lang/calendar-fa", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/snap.svg/dist/snap.svg", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("game/logoDesignClass", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("component/tabContentBuilder", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("game/setting", array('block' => 'scriptBottom')); //will load the script bottom of the page
//END_MINI

?>

<script>
    var fc=fc||{};
    fc.response  = <?php echo(json_encode($response)); ?>;
    console.log(fc.response);
</script>

<div class="title small-title">
</div>
<div class="section-tabs">
</div>
<div class="animation-height">
<div class="jsSection section-logodesign">
  <div class="clearfix" style="padding: 0 8px; margin-bottom: 16px;">
    <div style="position: absolute; top: 180px;right: 40px;width: 200px;height: 200px;">
      <svg id="preview" width="200px" height="180px"></svg>
    </div>
    <div class="target-wrapper clearfix drop-light-shadow">
      <div class="target-container">
      </div>
      <div class="palet-container">
      </div>
      <div class="card-narrow-footer">
        <button id="save-logo" class="btn btn-ok btn-center ladda-button" data-style="zoom-in" style="font-size: 14px"><span class="ladda-label"> <?php echo __("save"); ?></span></button>
        <button id="remove-logo" class="btn btn-error ladda-button" data-style="zoom-in" style="font-size: 14px"><span class="ladda-label"><?php echo __("cancel"); ?></span></button>
      </div>
    </div>
    <button id="save-db-logo" class="btn btn-ok btn-center ladda-button" data-style="zoom-in" style="font-size: 14px; display:none;"><span class="ladda-label">ذخیره db<?php echo __("save to db"); ?></span></button>
    <button id="save-preview" class="btn btn-ok btn-center ladda-button" data-style="zoom-in" style="font-size: 14px; display:none;"><span class="ladda-label">پیشنمایش<?php echo __("preview"); ?></span></button>
    <div class="control-story">
      <?php echo __("admin buttons"); ?>
    </div>
    <div class="control-panel clearfix">
      <div class="message-card drop-light-shadow" style="width: 600px; margin-right:0;">
        <div class="message-header">
          <?php echo __("select background and pattern"); ?>
        </div>
        <div class="message-body">
          <div class="category-selection clearfix">
            <div class="buttons clearfix">
              <div class="toggle background-toggle selected" data-target="back-selection">
                <span class="tab-icon motif-img-icon"></span><span class="icon-text"><?php echo __("background"); ?></span>
              </div>
              <div class="toggle background-toggle" data-target="art-selection">
                <span class="tab-icon fill-img-icon"></span><span class="icon-text"><?php echo __("pattern"); ?></span>
              </div>
            </div>
            <div class="categorys clearfix">
            </div>
          </div>
          <div class="clearfix nano art-selection">
            <div class="nano-content" style="direction: ltr">
              <div id="art-select" class="clearfix" style="margin-right: 28px;direction: rtl">
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="message-card drop-light-shadow" style="width: 344px; margin: 0; height: 230px">
        <div class="message-header">
          <?php echo __("pattern setting"); ?>
        </div>
        <div class="message-body clearfix" style="height: 200px;">
          <div class="logo-border clearfix">
            <div class="setting-title">
              <?php echo __("pattern border thickness"); ?>
            </div>
            <div class="setting-slider">
              <div class="col-xs-10 jsSlider" style="margin-top: 5px">

              </div>
              <div class="col-xs-2 jsValue">
1
              </div>
            </div>
          </div>
          <div class="clearfix">
            <div class="content-section">
              <div class="logo-setting">
                <div class="setting-palet">
                  <div class="color-palet" id="groundColor"></div>
                  <div class="color-palet" id="borderColor" style="display: none"></div>
                </div>
              </div>
            </div>
            <div class="button-section">
            <div class="toggle setting-toggle selected" data-target="groundColor">
              <span class="tab-icon back-color-icon"></span><span class="icon-text"><?php echo __("background color"); ?></span>
            </div>
            <div class="toggle setting-toggle" data-target="borderColor">
              <span class="tab-icon stroke-color-icon"></span><span class="icon-text"><?php echo __("border color"); ?></span>
            </div>
          </div>
          </div>
          <div class="logo-border disabled" id="fontTypeContainer">
            <div class="setting-title">
              <?php echo __("type of text"); ?> :
            </div>
            <div class="setting-slider" style="text-align: center;">
              <div class="text-type-item normal" data-type="Normal"></div>
              <div class="text-type-item curved-down" data-type="CurvedDown"></div>
              <div class="text-type-item curved-top" data-type="CurvedUp"></div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<div class="jsSection section-general-info">
  <div class="message-card drop-light-shadow" style="width: 200px; margin-left: 0;height:272px;">
    <div class="message-header">
      <span style="float:right;">
        <?php echo __("logo and team name"); ?>
      </span>
    </div>
    <div class="message-body clearfix team-info-sec">
      <div class="logo-150"></div>
      <div class="teamname-wrapper clearfix">
        <div class="teamname no-overflow"></div>
        <div class="edit-teamname" id="openTeamnamePop"></div>
      </div>
    </div>
  </div>
  <div class="message-card drop-light-shadow" style="width: 752px; margin-right: 8px;">
    <div class="message-header">
      <?php echo __("user profile and contacts"); ?>
    </div>
    <div class="message-body clearfix has-footer">
      <form class="form-horizontal clearfix update-user-info" id="info-from">
        <div class="message-col">
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2">
              <input type="text" class="form-control" id="formName">
            </div>
            <label for="formName" class="col-sm-4 control-label"><?php echo __("name"); ?>:</label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2">
              <input type="text" class="form-control" id="formFamily">
            </div>
            <label for="formFamily" class="col-sm-4 control-label"><?php echo __("family"); ?>:</label>
          </div>
          <div class="form-group form-inline" style="margin-top: -12px;">
            <div class="col-sm-6 col-sm-offset-2">
              <div class="radio inline">
                <label>
                  <input type="radio" name="formGender" id="formMan" value="man" checked>
                  <?php echo __("man"); ?>
                </label>
              </div>
              <div class="radio inline">
                <label>
                  <input type="radio" name="formGender" id="formWoman" value="woman">
                  <?php echo __("woman"); ?>
                </label>
              </div>
            </div>
            <label class="col-sm-4 control-label necessary"><?php echo __("sex"); ?>:</label>
          </div>
          <div class="form-group form-inline" style="margin-top: -12px;">
            <div class="col-sm-6 col-sm-offset-2">
              <div class="radio inline">
                <label>
                  <input type="radio" name="formLang" id="formFarsi" value="fa" checked>
                  فارسی
                </label>
              </div>
              <div class="radio inline">
                <label>
                  <input type="radio" name="formLang" id="formEng" value="en">
                  English
                </label>
              </div>
              <div class="radio inline">
                <label>
                  <input type="radio" name="formLang" id="formArab" value="ar">
                            عربی
                </label>
              </div>
            </div>
            <label class="col-sm-4 control-label necessary"><?php echo __("language"); ?>:</label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2">
              <input type="text" class="form-control" id="formBirthday">
            </div>
            <label for="formBirthday" class="col-sm-4 control-label"><?php echo __("birthday"); ?>:</label>
          </div>
        </div>
        <div class="message-col">
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2">
              <select class="form-control" id="formState">
                <option value="-">-</option><option value="Afghanistan (افغانستان)">Afghanistan (افغانستان)</option><option value="Aland Islands">Aland Islands</option><option value="Albania (Shqipëria)">Albania (Shqipëria)</option><option value="Algeria (الجزائر)">Algeria (الجزائر)</option><option value="American Samoa">American Samoa</option><option value="Andorra">Andorra</option><option value="Angola">Angola</option><option value="Anguilla">Anguilla</option><option value="Antarctica">Antarctica</option><option value="Antigua and Barbuda">Antigua and Barbuda</option><option value="Argentina">Argentina</option><option value="Armenia (Հայաստան)">Armenia (Հայաստան)</option><option value="Aruba">Aruba</option><option value="Australia">Australia</option><option value="Austria (Österreich)">Austria (Österreich)</option><option value="Azerbaijan (Azərbaycan)">Azerbaijan (Azərbaycan)</option><option value="Bahamas">Bahamas</option><option value="Bahrain (البحرين)">Bahrain (البحرين)</option><option value="Bangladesh (বাংলাদেশ)">Bangladesh (বাংলাদেশ)</option><option value="Barbados">Barbados</option><option value="Belarus (Белару́сь)">Belarus (Белару́сь)</option><option value="Belgium (België)">Belgium (België)</option><option value="Belize">Belize</option><option value="Benin (Bénin)">Benin (Bénin)</option><option value="Bermuda">Bermuda</option><option value="Bhutan (འབྲུག་ཡུལ)">Bhutan (འབྲུག་ཡུལ)</option><option value="Bolivia">Bolivia</option><option value="Bosnia and Herzegovina (Bosna i Hercegovina)">Bosnia and Herzegovina (Bosna i Hercegovina)</option><option value="Botswana">Botswana</option><option value="Bouvet Island">Bouvet Island</option><option value="Brazil (Brasil)">Brazil (Brasil)</option><option value="British Indian Ocean Territory">British Indian Ocean Territory</option><option value="Brunei (Brunei Darussalam)">Brunei (Brunei Darussalam)</option><option value="Bulgaria (България)">Bulgaria (България)</option><option value="Burkina Faso">Burkina Faso</option><option value="Burundi (Uburundi)">Burundi (Uburundi)</option><option value="Cambodia (Kampuchea)">Cambodia (Kampuchea)</option><option value="Cameroon (Cameroun)">Cameroon (Cameroun)</option><option value="Canada">Canada</option><option value="Cape Verde (Cabo Verde)">Cape Verde (Cabo Verde)</option><option value="Cayman Islands">Cayman Islands</option><option value="Central African Republic (République Centrafricaine)">Central African Republic (République Centrafricaine)</option><option value="Chad (Tchad)">Chad (Tchad)</option><option value="Chile">Chile</option><option value="China (中国)">China (中国)</option><option value="Christmas Island">Christmas Island</option><option value="Cocos Islands">Cocos Islands</option><option value="Colombia">Colombia</option><option value="Comoros (Comores)">Comoros (Comores)</option><option value="Congo">Congo</option><option value="Congo, Democratic Republic of the">Congo, Democratic Republic of the</option><option value="Cook Islands">Cook Islands</option><option value="Costa Rica">Costa Rica</option><option value="Côte dIvoire">Côte dIvoire</option><option value="Croatia (Hrvatska)">Croatia (Hrvatska)</option><option value="Cuba">Cuba</option><option value="Cyprus (Κυπρος)">Cyprus (Κυπρος)</option><option value="Czech Republic (Česko)">Czech Republic (Česko)</option><option value="Denmark (Danmark)">Denmark (Danmark)</option><option value="Djibouti">Djibouti</option><option value="Dominica">Dominica</option><option value="Dominican Republic">Dominican Republic</option><option value="Ecuador">Ecuador</option><option value="Egypt (مصر)">Egypt (مصر)</option><option value="El Salvador">El Salvador</option><option value="Equatorial Guinea (Guinea Ecuatorial)">Equatorial Guinea (Guinea Ecuatorial)</option><option value="Eritrea (Ertra)">Eritrea (Ertra)</option><option value="Estonia (Eesti)">Estonia (Eesti)</option><option value="Ethiopia (Ityopiya)">Ethiopia (Ityopiya)</option><option value="Falkland Islands">Falkland Islands</option><option value="Faroe Islands">Faroe Islands</option><option value="Fiji">Fiji</option><option value="Finland (Suomi)">Finland (Suomi)</option><option value="France">France</option><option value="French Guiana">French Guiana</option><option value="French Polynesia">French Polynesia</option><option value="French Southern Territories">French Southern Territories</option><option value="Gabon">Gabon</option><option value="Gambia">Gambia</option><option value="Georgia (საქართველო)">Georgia (საქართველო)</option><option value="Germany (Deutschland)">Germany (Deutschland)</option><option value="Ghana">Ghana</option><option value="Gibraltar">Gibraltar</option><option value="Greece (Ελλάς)">Greece (Ελλάς)</option><option value="Greenland">Greenland</option><option value="Grenada">Grenada</option><option value="Guadeloupe">Guadeloupe</option><option value="Guam">Guam</option><option value="Guatemala">Guatemala</option><option value="Guernsey">Guernsey</option><option value="Guinea (Guinée)">Guinea (Guinée)</option><option value="Guinea-Bissau (Guiné-Bissau)">Guinea-Bissau (Guiné-Bissau)</option><option value="Guyana">Guyana</option><option value="Haiti (Haïti)">Haiti (Haïti)</option><option value="Heard Island and McDonald Islands">Heard Island and McDonald Islands</option><option value="Honduras">Honduras</option><option value="Hong Kong">Hong Kong</option><option value="Hungary (Magyarország)">Hungary (Magyarország)</option><option value="Iceland (Ísland)">Iceland (Ísland)</option><option value="India">India</option><option value="Indonesia">Indonesia</option><option value="Iran (ایران)">Iran (ایران)</option><option value="Iraq (العراق)">Iraq (العراق)</option><option value="Ireland">Ireland</option><option value="Isle of Man">Isle of Man</option><option value="Italy (Italia)">Italy (Italia)</option><option value="Jamaica">Jamaica</option><option value="Japan (日本)">Japan (日本)</option><option value="Jersey">Jersey</option><option value="Jordan (الاردن)">Jordan (الاردن)</option><option value="Kazakhstan (Қазақстан)">Kazakhstan (Қазақстан)</option><option value="Kenya">Kenya</option><option value="Kiribati">Kiribati</option><option value="Kuwait (الكويت)">Kuwait (الكويت)</option><option value="Kyrgyzstan (Кыргызстан)">Kyrgyzstan (Кыргызстан)</option><option value="Laos (ນລາວ)">Laos (ນລາວ)</option><option value="Latvia (Latvija)">Latvia (Latvija)</option><option value="Lebanon (لبنان)">Lebanon (لبنان)</option><option value="Lesotho">Lesotho</option><option value="Liberia">Liberia</option><option value="Libya (ليبيا)">Libya (ليبيا)</option><option value="Liechtenstein">Liechtenstein</option><option value="Lithuania (Lietuva)">Lithuania (Lietuva)</option><option value="Luxembourg (Lëtzebuerg)">Luxembourg (Lëtzebuerg)</option><option value="Macao">Macao</option><option value="Macedonia (Македонија)">Macedonia (Македонија)</option><option value="Madagascar (Madagasikara)">Madagascar (Madagasikara)</option><option value="Malawi">Malawi</option><option value="Malaysia">Malaysia</option><option value="Maldives (ގުޖޭއްރާ ޔާއްރިހޫމްޖ)">Maldives (ގުޖޭއްރާ ޔާއްރިހޫމްޖ)</option><option value="Mali">Mali</option><option value="Malta">Malta</option><option value="Marshall Islands">Marshall Islands</option><option value="Martinique">Martinique</option><option value="Mauritania (موريتانيا)">Mauritania (موريتانيا)</option><option value="Mauritius">Mauritius</option><option value="Mayotte">Mayotte</option><option value="Mexico (México)">Mexico (México)</option><option value="Micronesia">Micronesia</option><option value="Moldova">Moldova</option><option value="Monaco">Monaco</option><option value="Mongolia (Монгол Улс)">Mongolia (Монгол Улс)</option><option value="Montenegro (Црна Гора)">Montenegro (Црна Гора)</option><option value="Montserrat">Montserrat</option><option value="Morocco (المغرب)">Morocco (المغرب)</option><option value="Mozambique (Moçambique)">Mozambique (Moçambique)</option><option value="Myanmar (Burma)">Myanmar (Burma)</option><option value="Namibia">Namibia</option><option value="Nauru (Naoero)">Nauru (Naoero)</option><option value="Nepal (नेपाल)">Nepal (नेपाल)</option><option value="Netherlands (Nederland)">Netherlands (Nederland)</option><option value="Netherlands Antilles">Netherlands Antilles</option><option value="New Caledonia">New Caledonia</option><option value="New Zealand">New Zealand</option><option value="Nicaragua">Nicaragua</option><option value="Niger">Niger</option><option value="Nigeria">Nigeria</option><option value="Niue">Niue</option><option value="Norfolk Island">Norfolk Island</option><option value="Northern Mariana Islands">Northern Mariana Islands</option><option value="North Korea (조선)">North Korea (조선)</option><option value="Norway (Norge)">Norway (Norge)</option><option value="Oman (عمان)">Oman (عمان)</option><option value="Pakistan (پاکستان)">Pakistan (پاکستان)</option><option value="Palau (Belau)">Palau (Belau)</option><option value="Palestinian Territories">Palestinian Territories</option><option value="Panama (Panamá)">Panama (Panamá)</option><option value="Papua New Guinea">Papua New Guinea</option><option value="Paraguay">Paraguay</option><option value="Peru (Perú)">Peru (Perú)</option><option value="Philippines (Pilipinas)">Philippines (Pilipinas)</option><option value="Pitcairn">Pitcairn</option><option value="Poland (Polska)">Poland (Polska)</option><option value="Portugal">Portugal</option><option value="Puerto Rico">Puerto Rico</option><option value="Qatar (قطر)">Qatar (قطر)</option><option value="Reunion">Reunion</option><option value="Romania (România)">Romania (România)</option><option value="Russia (Россия)">Russia (Россия)</option><option value="Rwanda">Rwanda</option><option value="Saint Helena">Saint Helena</option><option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option><option value="Saint Lucia">Saint Lucia</option><option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option><option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option><option value="Samoa">Samoa</option><option value="San Marino">San Marino</option><option value="São Tomé and Príncipe">São Tomé and Príncipe</option><option value="Saudi Arabia (المملكة العربية السعودية)">Saudi Arabia (المملكة العربية السعودية)</option><option value="Senegal (Sénégal)">Senegal (Sénégal)</option><option value="Serbia (Србија)">Serbia (Србија)</option><option value="Serbia and Montenegro (Србија и Црна Гора)">Serbia and Montenegro (Србија и Црна Гора)</option><option value="Seychelles">Seychelles</option><option value="Sierra Leone">Sierra Leone</option><option value="Singapore (Singapura)">Singapore (Singapura)</option><option value="Slovakia (Slovensko)">Slovakia (Slovensko)</option><option value="Slovenia (Slovenija)">Slovenia (Slovenija)</option><option value="Solomon Islands">Solomon Islands</option><option value="Somalia (Soomaaliya)">Somalia (Soomaaliya)</option><option value="South Africa">South Africa</option><option value="South Georgia and the South Sandwich Islands">South Georgia and the South Sandwich Islands</option><option value="South Korea (한국)">South Korea (한국)</option><option value="Spain (España)">Spain (España)</option><option value="Sri Lanka">Sri Lanka</option><option value="Sudan (السودان)">Sudan (السودان)</option><option value="Suriname">Suriname</option><option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option><option value="Swaziland">Swaziland</option><option value="Sweden (Sverige)">Sweden (Sverige)</option><option value="Switzerland (Schweiz)">Switzerland (Schweiz)</option><option value="Syria (سوريا)">Syria (سوريا)</option><option value="Taiwan (台灣)">Taiwan (台灣)</option><option value="Tajikistan (Тоҷикистон)">Tajikistan (Тоҷикистон)</option><option value="Tanzania">Tanzania</option><option value="Thailand (ราชอาณาจักรไทย)">Thailand (ราชอาณาจักรไทย)</option><option value="Timor-Leste">Timor-Leste</option><option value="Togo">Togo</option><option value="Tokelau">Tokelau</option><option value="Tonga">Tonga</option><option value="Trinidad and Tobago">Trinidad and Tobago</option><option value="Tunisia (تونس)">Tunisia (تونس)</option><option value="Turkey (Türkiye)">Turkey (Türkiye)</option><option value="Turkmenistan (Türkmenistan)">Turkmenistan (Türkmenistan)</option><option value="Turks and Caicos Islands">Turks and Caicos Islands</option><option value="Tuvalu">Tuvalu</option><option value="Uganda">Uganda</option><option value="Ukraine (Україна)">Ukraine (Україна)</option><option value="United Arab Emirates (الإمارات العربيّة المتّحدة)">United Arab Emirates (الإمارات العربيّة المتّحدة)</option><option value="United Kingdom">United Kingdom</option><option value="United States">United States</option><option value="United States minor outlying islands">United States minor outlying islands</option><option value="Uruguay">Uruguay</option><option value="Uzbekistan (Ozbekiston)">Uzbekistan (Ozbekiston)</option><option value="Vanuatu">Vanuatu</option><option value="Vatican City (Città del Vaticano)">Vatican City (Città del Vaticano)</option><option value="Venezuela">Venezuela</option><option value="Vietnam (Việt Nam)">Vietnam (Việt Nam)</option><option value="Virgin Islands, British">Virgin Islands, British</option><option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option><option value="Wallis and Futuna">Wallis and Futuna</option><option value="Western Sahara (الصحراء الغربية)">Western Sahara (الصحراء الغربية)</option><option value="Yemen (اليمن)">Yemen (اليمن)</option><option value="Zambia">Zambia</option><option value="Zimbabwe">Zimbabwe</option>
              </select>
            </div>
            <label for="formState" class="col-sm-4 control-label"><?php echo __("country"); ?>:</label>
          </div>
          <div class="form-group">
            <div class="col-sm-8">
              <textarea class="form-control" rows="3" id="formAddress" style="width: 169px"></textarea>
            </div>
            <label for="formAddress" class="col-sm-4 control-label"><?php echo __("address"); ?>:</label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2">
              <input type="text" class="form-control" id="formPhone">
            </div>
            <label for="formPhone" class="col-sm-4 control-label"><?php echo __("mobile number"); ?>:</label>
          </div>
        </div>
        <div class="card-narrow-footer">
          <div class="col-sm-2" style="float: right;"><?php echo __("mandatory fields"); ?>  <span class="field-necessary">*</span></div>
          <button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in" style="font-size: 14px"><span class="ladda-label"><?php echo __("save"); ?></span></button>
        </div>
      </form>
    </div>
  </div>
</div>
<div class="jsSection section-security">
  <div class="message-card drop-light-shadow" style="width: 472px; margin-left: 8px;">
    <div class="message-header">
      <?php echo __("change password"); ?>
    </div>
    <div class="message-body clearfix has-footer">
      <form class="form-horizontal clearfix pass-form">
        <div class="form-group">
          <div class="col-sm-6 col-sm-offset-2 form-validation">
            <input type="password" class="form-control" id="passOld"
                   data-parsley-required data-parsley-required-message="<?php echo __("you should enter last pass"); ?>">
            <div class="error-sign" title="">!
              <div class="validation-mes"></div>
            </div>
          </div>
          <label for="passOld" class="col-sm-4 control-label necessary"><?php echo __("old pass"); ?>:</label>
        </div>
        <div class="form-group">
          <div class="col-sm-6 col-sm-offset-2 form-validation">
            <input type="password" class="form-control" id="passNew"
                   data-parsley-required data-parsley-required-message="<?php echo __("you should enter new pass"); ?>">
            <div class="error-sign" title="">!
              <div class="validation-mes"></div>
            </div>
          </div>
          <label for="passNew" class="col-sm-4 control-label necessary"><?php echo __("new pass"); ?>:</label>
        </div>
        <div class="form-group">
          <div class="col-sm-6 col-sm-offset-2 form-validation">
            <input type="password" class="form-control" id="passNewRepeat"
                   data-parsley-required data-parsley-required-message="<?php echo __("repeat new pass"); ?>"
                   data-parsley-sameas="passNew" data-parsley-sameas-message="<?php echo __("you should enter same as new pass"); ?>">
            <div class="error-sign" title="">!
              <div class="validation-mes"></div>
            </div>
          </div>
          <label for="passNewRepeat" class="col-sm-4 control-label necessary"><?php echo __("repeat new pass"); ?>:</label>
        </div>
        <div class="card-narrow-footer">
          <div class="col-sm-3" style="float: right;"><?php echo __("mandatory fields"); ?><span class="field-necessary">*</span></div>
          <button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in" style="font-size: 14px"><span class="ladda-label"><?php echo __("save"); ?></span></button>
        </div>
      </form>
    </div>
  </div>
  <div class="message-card drop-light-shadow" style="width: 472px; margin-right: 8px;height: 215px;">
    <div class="message-header">
      <?php echo __("change email"); ?>
    </div>
    <div class="message-body clearfix" style="height: 187px;">
      <form class="form-horizontal clearfix email-from">
        <div class="form-group">
          <div class="col-sm-6 col-sm-offset-2 form-validation">
            <input type="text" class="form-control" id="formEmailOld"
                   data-parsley-required data-parsley-required-message="<?php echo __("you should enter last email"); ?>"
                   data-parsley-type="email" data-parsley-type-message="<?php echo __("emailFormat"); ?>" >
            <div class="error-sign" title="">!
              <div class="validation-mes"></div>
            </div>
          </div>
          <label for="formEmailOld" class="col-sm-4 control-label necessary"><?php echo __("last email"); ?>:</label>
        </div>
        <div class="form-group">
          <div class="col-sm-6 col-sm-offset-2 form-validation">
            <input type="text" class="form-control" id="formEmailNew"
                   data-parsley-required data-parsley-required-message="<?php echo __("you must enter new email"); ?>"
                   data-parsley-type="email" data-parsley-type-message="<?php echo __("emailFormat"); ?>" >
            <div class="error-sign" title="">!
              <div class="validation-mes"></div>
            </div>
          </div>
          <label for="formEmailNew" class="col-sm-4 control-label necessary"><?php echo __("new email"); ?>:</label>
        </div>
        <div class="card-narrow-footer">
          <div class="col-sm-3" style="float: right;"><?php echo __("mandatory fields"); ?>  <span class="field-necessary">*</span></div>
          <button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in" style="font-size: 14px"><span class="ladda-label"><?php echo __("save"); ?></span></button>
          <button class="btn btn-error btn-inline ladda-button google-login-btn" data-style="zoom-in" style="font-size: 14px; width: 170px;">
            <img src="<?php echo $this->Url->build('/'); ?>img/template/icons/Gplus.png" style="position:absolute; left:2px; top:0; height: 34px;"><span class="ladda-label"><?php echo __("connect google account"); ?>  </span></button>
        </div>
      </form>
    </div>
  </div>
</div>
</div>

<img  width="200px" height="180px" id="previewImg" style="display: none">
<canvas  width="200px" height="180px" id="previewcanvas" style="display: none"></canvas>
<script>
  if(fc.response.userInfo.User['gmail_account']){
    $('.google-login-btn .ladda-label').html('<?php echo __("discount google"); ?>');
  }
  $('.google-login-btn').click(function(event) {
    event.preventDefault();
    if(fc.response.userInfo.User['gmail_account']){
      $.ajax({
        url: fc.address+'users/unlinkGoogle',
        method: 'POST',
        success:function(d) {
          fc.showServerPrompt(false,d);
          d=JSON.parse(d);
          if(d.status=='success'){
            fc.response.userInfo.User['gmail_account']=false;
            $('.google-login-btn .ladda-label').html('<?php echo __("connect google"); ?>');
          }
        }
      });
      return;
    }
    var php_tocken = "<?php echo $tocken; ?>";
    var php_url = "<?php echo $url; ?>";
    var php_redirect = "<?php echo $redirect; ?>";
    var link = php_url+'?'+
        'client_id=962458765025-hh5589obah5jnqlnd09d2ul71jgj4h7a.apps.googleusercontent.com&'+
        'response_type=code&'+
        'scope=openid%20email%20profile&'+
        'redirect_uri='+php_redirect+'&'+
        'state='+php_tocken+'&';
//		'login_hint=jsmith@example.com&'+
//		'openid.realm=example.com&'+
//		'hd=example.com';
    window.location=link;
  });
</script>