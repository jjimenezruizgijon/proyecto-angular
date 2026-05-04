import { Routes } from '@angular/router';
import { MenuAdminComponent } from './components/menu-admin/menu-admin';
import { UserManagerComponent } from './components/user-manager/user-manager';
import { HolidaysChartComponent } from './components/holidays-chart/holidays-chart';

export const routes: Routes = [
    { path: '', redirectTo: '/menu-admin', pathMatch: 'full' },
    { path: 'menu-admin', component: MenuAdminComponent },
    { path: 'users', component: UserManagerComponent },
    { path: 'holidays', component: HolidaysChartComponent }
];
