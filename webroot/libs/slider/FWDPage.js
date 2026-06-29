var fc=fc||{};
var body_el = null;
var playlist1_el = null;
var playlist1SingleCat_el = null;
var playlist2_el = null;
var playlist2SingleCat_el = null;
var myDiv_el = null;
var slidersHolder_el = null;
var mainSlidersHolder_el = null;
var thumbsHolder_el = null;

var td_els;
var mainHeader_el = null;
var menuHolder_el = null;
var whatIsMainText_el = null;
var logoImage_img = null;
var mainFeatureTableHolder_el = null;
var col1_el = null;
var col2_el = null;
var specialNotes_el = null;

var windowH = 0;

var resizeHandlerId_to;

//##################################//
/* initialize page */
//##################################//
fc.initSlider=function ()
{
	body_el = document.getElementsByTagName('body')[0];
	
	playlist1_el = document.getElementById("playList1");
	playlist1SingleCat_el = document.getElementById("playList2SingleCat");
	playlist2_el = document.getElementById("playList3");
	playlist2SingleCat_el = document.getElementById("playList4SingleCat");
	
	menuHolder_el = document.getElementById("menuHolder");
	thumbsHolder_el = document.getElementById("thumbsHolder");
	slidersHolder_el = document.getElementById("slidersHolder");
	mainSlidersHolder_el = document.getElementById("mainSlidersHolder");
	
	myDiv_el = document.getElementById("myDiv");
	whyBuyImage_el = document.getElementById("whyBuy");
	logoImage_img = document.getElementById("logoImage");
	
	td_els = document.getElementsByTagName("td"); 
	specialNotes_el = document.getElementById("specialNotes");
	whatIsMainText_el = document.getElementById("whatIsMainText");
	mainFeatureTableHolder_el  = document.getElementById("mainFeatureTableHolder");
	col1_el = document.getElementById("col1");
	col2_el = document.getElementById("col2");
	mainHeader_el = document.getElementById("mainHeader");

	if(window.addEventListener){
		window.addEventListener("resize", onResizeHandler);
		if(FWDR3DCarUtils.isFirefox){
			document.addEventListener("mozfullscreenchange", onFullScreenChange);
			document.removeEventListener("fullscreenchange", onFullScreenChange);
		}
	}else if(window.attachEvent){
		window.attachEvent("onresize", onResizeHandler);
	}
	
	setupCarousel();
	
	if (!FWDR3DCarUtils.isMobile && !FWDR3DCarUtils.isIEAndLessThen9 && (carousel.propsObj.showThumbnailsHtmlContent != "yes"))
	{
		carousel.addListener(FWDRoyal3DCarousel.INTRO_START, onIntroStart);
		carousel.addListener(FWDRoyal3DCarousel.INTRO_FINISH, onIntroFinish);
	}

	setTimeout( function(){
		//positionStuff();
		removePlayLists();
		}, 100);
};

//##################################//
/* Remove playlists for better performance */
//##################################//
function removePlayLists(){
	try{
		body_el.removeChild(playlist1_el);
	}catch(e){}
	
	try{
		body_el.removeChild(playlist1SingleCat_el);
	}catch(e){}
	
	try{
		body_el.removeChild(playlist2_el);
	}catch(e){}
	
	try{
		body_el.removeChild(playlist2SingleCat_el);
	}catch(e){}
};

//##################################//
/* Full screen change handler */
//##################################//
function onFullScreenChange(e){
	var isFullScreen = document.fullScreen || !document.mozFullScreen;
	if(isFullScreen){
		clearTimeout(resizeHandlerId_to); 
		resizeHandlerId_to = setTimeout(positionStuff, 90);
	}
}

//#####################################//
/* resize handler */
//#####################################//
function onResizeHandler(){
	if(FWDR3DCarUtils.isMobile){
		clearTimeout(resizeHandlerId_to); 
		resizeHandlerId_to = setTimeout(positionStuff, 90);
	}else{
		positionStuff();
		if(FWDR3DCarUtils.isIE){
			clearTimeout(resizeHandlerId_to); 
			resizeHandlerId_to = setTimeout(positionStuff, 90);
		}
	}
}

//#####################################//
/* position stuff */
//#####################################//
function positionStuff(){
	var viewportSize = FWDR3DCarUtils.getViewportSize();
	windowH = viewportSize.h;
}

function onIntroStart()
{

}

function onIntroFinish()
{

}