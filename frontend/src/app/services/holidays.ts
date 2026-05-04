import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

export interface Holiday {
  date: string;
  localName: string;
  name: string;
  countryCode: string;
  global: boolean;
}

@Injectable({
  providedIn: 'root'
})
export class HolidaysService {
  private apiUrl = 'https://date.nager.at/api/v3/PublicHolidays';

  constructor(private http: HttpClient) { }

  getHolidays(year: number, countryCode: string = 'ES'): Observable<Holiday[]> {
    return this.http.get<Holiday[]>(`${this.apiUrl}/${year}/${countryCode}`);
  }
}
