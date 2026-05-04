import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { ApiService, Dish } from '../../services/api';

@Component({
  selector: 'app-menu-admin',
  imports: [CommonModule, FormsModule],
  templateUrl: './menu-admin.html',
  styleUrl: './menu-admin.scss'
})
export class MenuAdminComponent implements OnInit {
  dishes: Dish[] = [];
  
  currentDish: Dish = {
    name: '',
    description: '',
    price_tapa: null,
    price_media: null,
    price_plato: null,
    image: '',
    category_id: 1
  };

  isEditing = false;

  constructor(private api: ApiService) {}

  ngOnInit(): void {
    this.loadDishes();
  }

  loadDishes(): void {
    this.api.getDishes().subscribe({
      next: (data) => this.dishes = data,
      error: (err) => console.error('Error loading dishes', err)
    });
  }

  saveDish(): void {
    if (this.isEditing && this.currentDish.id) {
      this.api.updateDish(this.currentDish.id, this.currentDish).subscribe(() => {
        this.loadDishes();
        this.resetForm();
      });
    } else {
      this.api.createDish(this.currentDish).subscribe(() => {
        this.loadDishes();
        this.resetForm();
      });
    }
  }

  editDish(dish: Dish): void {
    this.currentDish = { ...dish };
    this.isEditing = true;
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  deleteDish(id: number): void {
    if (confirm('¿Seguro que quieres eliminar este plato?')) {
      this.api.deleteDish(id).subscribe(() => {
        this.loadDishes();
      });
    }
  }

  resetForm(): void {
    this.currentDish = {
      name: '',
      description: '',
      price_tapa: null,
      price_media: null,
      price_plato: null,
      image: '',
      category_id: 1
    };
    this.isEditing = false;
  }
}
