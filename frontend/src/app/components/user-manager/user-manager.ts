import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { UserService, User } from '../../services/user';

@Component({
  selector: 'app-user-manager',
  imports: [CommonModule],
  templateUrl: './user-manager.html',
  styleUrl: './user-manager.scss'
})
export class UserManagerComponent implements OnInit {
  users: User[] = [];

  constructor(private userService: UserService) {}

  ngOnInit(): void {
    this.loadUsers();
  }

  loadUsers(): void {
    this.userService.getUsers().subscribe({
      next: (data) => this.users = data,
      error: (err) => console.error('Error loading users', err)
    });
  }

  toggleRole(user: User): void {
    const newRole = user.role === 'admin' ? 'cliente' : 'admin';
    const message = newRole === 'admin' 
      ? `¿Convertir a ${user.name} en Administrador? Tendrá acceso total.`
      : `¿Quitar permisos de administrador a ${user.name}? Pasará a ser Cliente.`;

    if (confirm(message)) {
      this.userService.updateRole(user.id, newRole).subscribe(() => {
        this.loadUsers();
      });
    }
  }
}
