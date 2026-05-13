<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Home/index';
$route['api/create'] = 'Home/apiCreate';
$route['api/export-db'] = 'Database/exportDB';
$route['migrate'] = 'Migrate/index';
$route['players'] = 'Person/list';
$route['404_override'] = 'errors/page_missing';
$route['blog'] = 'Home/blog';
// $route['squad-builder'] = 'Person/buildTeam';

$route['admin'] = 'Admin/admin';
$route['admin/logout'] = 'Admin/logout';
$route['admin/login'] = 'Admin/view_login';
$route['admin/user'] = 'User/index';
$route['admin/login_admin'] = 'Admin/login_admin';

// $route['api/tournament/copy'] = 'Tournament/copyData';
$route['api/team/copy'] = 'Team/copyData';
$route['api/league/copy'] = 'League/copyData';
$route['api/team/get-build-team'] = 'Team/getBuildTeam';

// $route['team-color'] = 'Country/list';

$route['api/country/copy'] = 'Country/copyData';
$route['api/country/search'] = 'Country/search';
$route['api/country/total-person'] = 'Country/totalPerson';

$route['api/ajax/search-person'] = 'Person/ajaxSearch';
$route['api/ajax/list-person'] = 'Home/ajaxSearchPerson';
$route['api/ajax/listThayCauThu'] = 'Person/listThayCauThu';

$route['api/ajax/search'] = 'BuildTeam/ajaxSearch';

$route['api/skill/copy'] = 'Skill/copyData';
$route['api/traits/copy'] = 'Traits/copyData';
$route['api/nation/copy'] = 'Nation/copyData';
$route['api/person/copy'] = 'Person/copyData';
$route['api/person/list'] = 'Person/apiList';
$route['api/person/getHtml/(:any)'] = 'Person/getHtml/$1';
$route['api/person/update'] = 'Person/update';
$route['api/person/update-trait'] = 'Person/updateTraitPerson';
$route['api/person/search'] = 'Person/search';
$route['api/person/box-search'] = 'Person/getBoxSearch';
$route['api/person/show-detail'] = 'Person/showDetail';

$route['admin/person_tournament/form'] = 'PersonTournament/form';
$route['admin/person_tournament/form/(:any)'] = 'PersonTournament/form/$1';

$route['admin/person_tournament/form_clb/(:any)'] = 'PersonTournament/formClb/$1';

$route['admin/person_tournament/save'] = 'PersonTournament/save';
$route['admin/person_tournament'] = 'PersonTournament/index';
$route['admin/person_tournament/import'] = 'PersonTournament/importData';


$route['api/team-color/list'] = 'PersonTournament/getListTeamColor';

$route['admin/club/form'] = 'Club/form';
$route['admin/club/form/(:any)'] = 'Club/form/$1';
$route['admin/club/save'] = 'Club/save';
$route['admin/club'] = 'Club/index';

$route['admin/country/form'] = 'Country/form';
$route['admin/country/form/(:any)'] = 'Country/form/$1';
$route['admin/country/save'] = 'Country/save';
$route['admin/country'] = 'Country/index';

$route['api/ajaxListPerson'] = 'Home/ajaxListPerson';

$route['admin/tournaments/form'] = 'Tournament/form';

$route['admin/tournaments/form/(:any)'] = 'Tournament/form/$1';
$route['admin/tournaments/save'] = 'Tournament/save';
$route['admin/tournaments'] = 'Tournament/index';
$route['admin/tournaments/updateTotalPerson'] = 'Tournament/updateTotalPerson';
$route['admin/tournaments/persons/(:any)'] = 'Tournament/personList/$1';
$route['admin/tournaments/persons/use/(:any)'] = 'Tournament/personUse/$1';
$route['admin/tournaments/update-type'] = 'Tournament/updateType';

$route['cart/add'] = 'Cart/addCart';
$route['cart/get'] = 'Cart/getCart';
$route['cart/addUserInfo'] = 'Cart/addUserInfo';
$route['cart/delete'] = 'Cart/deleteCart';
$route['gio-hang'] = 'Cart/index';
$route['thanh-toan-don-hang'] = 'Cart/payment';
$route['xac-nhan-thong-tin'] = 'Cart/confirmInfo';
$route['hoan-thanh-don-hang'] = 'Cart/success';

$route['admin/page_meta/form'] = 'PageMeta/form';
$route['admin/page_meta/form/(:any)'] = 'PageMeta/form/$1';
$route['admin/page_meta/save'] = 'PageMeta/save';
$route['admin/page_meta'] = 'PageMeta/index';

$route['admin/traits/form'] = 'Traits/form';
$route['admin/traits/form/(:any)'] = 'Traits/form/$1';
$route['admin/traits'] = 'Traits/index';

$route['admin/question/form'] = 'Question/form';
$route['admin/question/form/(:any)'] = 'Question/form/$1';
$route['admin/question/save'] = 'Question/save';
$route['admin/question'] = 'Question/index';
$route['admin/question/delete'] = 'Question/delete';


$route['admin/ticket'] = 'Ticket/index';
$route['admin/ticket/delete-all'] = 'Ticket/deleteAll';

// $route['admin/team_color/form'] = 'TeamColor/form';
// $route['admin/team_color/form/(:any)'] = 'TeamColor/form/$1';
// $route['admin/team_color/save'] = 'TeamColor/save';
// $route['admin/team_color'] = 'TeamColor/index';

$route['admin/add_blog'] = 'Admin/view_add_blog';
$route['admin/add_page'] = 'Admin/add_page';
$route['admin/ajax_add_blog'] = 'Admin/ajax_add_blog';
$route['admin/list_blog'] = 'Admin/list_blog';
$route['admin/list_blog/(:num)'] = 'Admin/list_blog';
$route['admin/add_chuyenmuc'] = 'Admin/view_add_chuyenmuc';
$route['admin/ajax_add_chuyenmuc'] = 'Admin/ajax_add_chuyenmuc';
$route['admin/list_chuyenmuc'] = 'Admin/list_chuyenmuc';
$route['admin/list_chuyenmuc/(:num)'] = 'Admin/list_chuyenmuc';
$route['admin/list_page'] = 'Admin/list_page';
$route['admin/list_url'] = 'Admin/list_url';
$route['admin/add_url'] = 'Admin/add_url';
$route['admin/ajax_url'] = 'Admin/ajax_url';
$route['admin/info'] = 'Admin/info';
$route['admin/ajax_author'] = 'Admin/ajax_author';
$route['admin/list_author'] = 'Admin/list_author';
$route['admin/pre_blog'] = 'Admin/pre_blog';
$route['admin/author/edit'] = 'Admin/authorEdit';
$route['search'] = 'Person/searchCauThu';


$route['api/create-sitemap'] = 'Home/createSiteMap';
$route['api/save-ticket'] = 'Ticket/save';

$route['player/compare/(:any)-vs-(:any)'] = 'Compare/index/$1/$2';

$route['players/(:any)-mua-(:any)'] = 'Person/detail/$1/$2';
$route['players/(:any)'] = 'Person/playerDetail/$1';
$host  = $_SERVER['HTTP_HOST'];
if($host == 'localhost:8012') {
    $route['players/(:any)-mua-(:any)'] = 'Person/detail/$1/$2';
    $route['squad-builder'] = 'Person/buildTeam';
}



$route['squad-builder'] = 'Person/buildTeam';
$route['exportDataTableUser'] = 'Person/exportDataTableUser';
// $route['nang-cap-the'] = 'Person/upgradeCard';
$route['tinh-thue-fco'] = 'Person/taxCaculator';
// $route['custom-card'] = 'Person/customCard';

$route['squads'] = 'squad/list';
$route['api/get-squads'] = 'squad/getSquadApi';

$route['admin/squad/delete'] = 'SquadAdmin/delete';
$route['admin/squad/form/(:any)'] = 'squad/form/$1';
$route['admin/squad']   = 'SquadAdmin/index';


$route['mua-the'] = 'Person/cardList';
$route['mua-the/(:any)'] = 'Person/cardDetail/$1';
// $route['team-color/(:any)'] = 'Person/teamColor/$1';
$route['author/(:any)'] = 'Home/author/$1';
// $route['team-color/(:any)'] = 'Person/teamColor/$1';
$route['author/(:any)'] = 'Home/author/$1';
// $route['(:any).html'] = 'Country/detail/$1';
$route['(:any)'] = 'Home/detail/$1';

// $route['api/clone-person'] = 'PersonTournament/cloneUser';
$route['api/person/list'] = 'PersonTournament/insertPlayer';
$route['api/insertPlayerNew'] = 'PersonTournament/insertPlayerNew';



$route['squad/save'] = 'squad/save';
$route['api/squad/share'] = 'squad/share';
$route['api/squad/like'] = 'squad/like';


$route['squad/master/(:any)'] = 'squad/master/$1';
$route['squad/(:any)'] = 'squad/custom/$1';
$route['squad-reviews/(:any)'] = 'squad/hero/$1';

$route['admin/team/create']        = 'Team/create';
$route['admin/team/store_ajax']    = 'Team/store_ajax';
$route['admin/team/form/(:num)']   = 'Team/form/$1';
$route['admin/team/edit/(:num)']   = 'Team/edit/$1';
$route['admin/team/update_ajax/(:num)'] = 'Team/update_ajax/$1';
$route['admin/team']   = 'Team/index';

$route['(:any)/(:any)'] = 'Errors/page_missing';




