/*timeStamp : Monday, January 17th 2022, 11:26:43 pm -05:00 EST*/
"use strict";$(function(){var $categoryBar,$superNav,$subNav,$superNavLinks,subNavSelector,subNavLinkSelector;if($("#__lenovo header.nuxt").length>0){var observer=new MutationObserver(function mutationCallback(){$superNav=$(".navBar .nuxt-link-active").siblings(".nav_sub"),$subNav=$superNav.find(".navBarSub>li"),$superNavLinks=$(".navBar a[data-keywords]"),subNavSelector="li",subNavLinkSelector="li>a[data-id]",initCategoryBar(),registerEvents(),observer.disconnect()});observer.observe($("header.nuxt")[0],{attributes:!0})}else $superNav=$(".m-superNav__link.supCategoryBar").siblings(".m-mastheadSubNav"),$subNav=$superNav.find(".m-mastheadSubNav__list .m-subNav"),$superNavLinks=$(".m-superNav__link"),subNavSelector=".m-subNav",subNavLinkSelector=".m-subNav__link",setTimeout(function(){initCategoryBar(),registerEvents()},1500);function initCategoryBar(){$subNav.each(function(){$(this).clone(!0,!0).appendTo(".m-categoryBar .m-categoryBar__wrapper")}),$superNavLinks.each(function(){$(this).clone(!0,!0).unbind().removeAttr("class data-logoid aria-haspopup").appendTo(".m-homepageMobileNav ul").wrap("<li></li>")}),$categoryBar=$(".m-categoryBar"),$categoryBar.find(".m-categoryBar__wrapper"),$categoryBar.find(".m-subNav"),$categoryBar.find(subNavSelector+" .m-megaMenu").remove(),$categoryBar.find(subNavSelector+" .icon.hover").remove(),$categoryBar.find(subNavSelector+" .icon").width("50").height("50"),equalHeights(!0)}function equalHeight(container){var currentTallest,prevHeight=0;$(container).each(function(){currentTallest=$(this).height(),0==prevHeight?prevHeight=currentTallest:prevHeight>currentTallest&&(currentTallest=prevHeight)}),$(container).height(currentTallest)}function equalHeights(init){var $categoryImage=$categoryBar.find(".icon"),$categoryTitle=$categoryBar.find("span"),$categoryBarLink=$categoryBar.find(subNavLinkSelector),$categoryBarItem=$categoryBar.find(subNavSelector);Foundation.MediaQuery.atLeast("large")?(equalHeight($categoryTitle),equalHeight($categoryImage),equalHeight($categoryBarLink),equalHeight($categoryBarItem)):equalHeight($categoryBarItem)}function registerEvents(){$("body").on("resizeme.zf.trigger",function(){equalHeights()}),$categoryBar.on("click",subNavLinkSelector,function(event){!function adobeAnalytics(message){window._satellite?(lmd.category=message,_satellite.track("categoryHome_clicked")):console.warn("_satellite function does not exist. event")}("Bottom | PCs | "+$(this).attr("data-id")+" | N/A")})}});

var getUrlParameter = function getUrlParameter(sParam) {
	var sPageURL = window.location.search.substring(1),
		sURLVariables = sPageURL.split('&'),
		sParameterName,
		i;

	for (i = 0; i < sURLVariables.length; i++) {
		sParameterName = sURLVariables[i].split('=');

		if (sParameterName[0] === sParam) {
			return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
		}
	}
	return false;
};
function addMeta(name, content){
	const oMeta = document.createElement('meta');
	oMeta.name = name;
	oMeta.content = content;
	document.getElementsByTagName('head')[0].appendChild(oMeta);
};
if(window.location.href.indexOf("verificationId") > -1){
	console.log("Sheer ID : Stauts Verfied, Yes");
	const sheerIdRestAPI = "https://services.sheerid.com/rest/v2"
	const verificationId = getUrlParameter('verificationId');
	const url = `${sheerIdRestAPI}/verification/${verificationId}/details`;
	const sheerIdAPIKey = "33b455d03e3e4cb3bc7c6a15759a3caa";
	console.log(`URL for sheerID is ${url}`);
	$.ajax({
		type: 'GET',
		url: url,
		beforeSend: function (xhr) {
			xhr.setRequestHeader('Authorization', `Bearer ${sheerIdAPIKey}`);
			xhr.setRequestHeader('Content-Type', 'application/json');
		},
		success:function(data){
			console.log(data);
			var sheerIDData = data;
			if (window._satellite) {
				lmd.sheeridverified = true;
				lmd.custom = "Sheer ID: Verified";
				_satellite.track("CustomInteraction");
			} else {
				console.warn("_satellite function does not exist. event");
			}
			console.log("*****Data", sheerIDData.personInfo.firstName);
			addMeta('cart.sheerIdVerificationId', sheerIDData.lastResponse.verificationId);
			addMeta('cart.sheerIdSegment', sheerIDData.confirmedSegments[0].segment);
			addMeta('cart.sheerIdSubSegment', sheerIDData.confirmedSegments[0].subSegment);
			addMeta('cart.sheerIdExpireDate', sheerIDData.confirmedSegments[0].endDate);
			addMeta('cart.sheerIdCurrentStep', sheerIDData.lastResponse.currentStep);
			addMeta('cart.sheeridFirstName', sheerIDData.personInfo.firstName);
			addMeta('cart.sheeridLastName', sheerIDData.personInfo.lastName);
			addMeta('cart.sheeridEmail', sheerIDData.personInfo.email);
			addMeta('cart.sheeridPhoneNumber', sheerIDData.personInfo.phoneNumber);
			addMeta('cart.sheeridCountry', sheerIDData.personInfo.country);
			addMeta('cart.sheeridLocale', sheerIDData.personInfo.locale);
			addMeta('cart.sheeridOrganizationName', sheerIDData.personInfo.organization.name);
		},
		error: function(xhr, thrownError){
			console.log(`error ${xhr.status}`);
			console.log(`error ${thrownError}`);
		}
	});
}