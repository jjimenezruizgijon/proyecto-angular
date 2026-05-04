import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

export interface Category {
  id: number;
  name: string;
}

export interface Dish {
  id?: number;
  name: string;
  description: string;
  price_tapa?: number | null;
  price_media?: number | null;
  price_plato?: number | null;
  image?: string;
  category_id: number;
  category?: Category;
}

@Injectable({
  providedIn: 'root'
})
export class ApiService {
  private apiUrl = 'https://ruix.iesruizgijon.es/jjimenez/final/backend/public/api/platos';

  constructor(private http: HttpClient) { }

  getDishes(): Observable<Dish[]> {
    return this.http.get<Dish[]>(this.apiUrl);
  }

  getDish(id: number): Observable<Dish> {
    return this.http.get<Dish>(`${this.apiUrl}/${id}`);
  }

  createDish(dish: Dish): Observable<Dish> {
    return this.http.post<Dish>(this.apiUrl, dish);
  }

  updateDish(id: number, dish: Dish): Observable<Dish> {
    return this.http.put<Dish>(`${this.apiUrl}/${id}`, dish);
  }

  deleteDish(id: number): Observable<any> {
    return this.http.delete(`${this.apiUrl}/${id}`);
  }
}
