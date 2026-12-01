<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Perfil - Inventario CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-2">Crear Perfil</h3>
                        <p class="text-muted text-center small mb-4">Crea tu tienda privada como Vendedor o ingresa la clave de Administrador.</p>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.post') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nombre completo</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Correo electrónico</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tipo de perfil</label>
                                <select name="role" id="roleSelect" class="form-select" required onchange="toggleRoleFields()">
                                    <option value="vendedor" {{ old('role', 'vendedor') === 'vendedor' ? 'selected' : '' }}>Vendedor (Crear mi tienda privada)</option>
                                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrador (Requiere contraseña especial)</option>
                                </select>
                            </div>

                            <div id="storeFields" class="border rounded p-3 mb-3 bg-white">
                                <h6 class="fw-bold text-primary mb-3">Datos de tu tienda privada</h6>

                                <div class="mb-3">
                                    <label class="form-label">Nombre de tu tienda</label>
                                    <input type="text" name="Nombre_Tienda" class="form-control" value="{{ old('Nombre_Tienda') }}" placeholder="Ej: Variedades El Sol">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tipo de tienda</label>
                                    <select name="tipo_tienda" class="form-select">
                                        <option value="">-- Selecciona el tipo de tienda --</option>
                                        @php
                                            $tipos = ['Abarrotes / Supermercado', 'Ropa y Calzado', 'Tecnología y Electrónica', 'Ferretería', 'Farmacia', 'Papelería', 'Restaurante / Comida', 'Cosméticos y Belleza', 'Otro'];
                                        @endphp
                                        @foreach ($tipos as $tipo)
                                            <option value="{{ $tipo }}" {{ old('tipo_tienda') === $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Dirección</label>
                                    <input type="text" name="Direccion" class="form-control" value="{{ old('Direccion') }}" placeholder="Ej: Calle 10 # 5-20">
                                </div>

                                <div class="mb-0">
                                    <label class="form-label">Teléfono (opcional)</label>
                                    <input type="text" name="Telefono" class="form-control" value="{{ old('Telefono') }}" placeholder="Ej: 3001234567">
                                </div>
                            </div>

                            <div class="mb-3 d-none" id="adminCodeField">
                                <label class="form-label text-danger fw-bold">Contraseña de autorización de Administrador</label>
                                <input type="password" name="admin_code" class="form-control border-danger" placeholder="Ingresa la clave de administrador">
                                <div class="form-text">Si no tienes esta clave, selecciona el perfil de Vendedor.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contraseña de acceso</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Confirmar contraseña</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mb-3">Crear perfil</button>
                        </form>

                        <div class="text-center border-top pt-3">
                            <a href="{{ route('login') }}" class="text-decoration-none small">&larr; Volver a iniciar sesión</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleRoleFields() {
            const role = document.getElementById('roleSelect').value;
            const adminField = document.getElementById('adminCodeField');
            const storeFields = document.getElementById('storeFields');

            if (role === 'admin') {
                adminField.classList.remove('d-none');
                storeFields.classList.add('d-none');
            } else {
                adminField.classList.add('d-none');
                storeFields.classList.remove('d-none');
            }
        }
        document.addEventListener('DOMContentLoaded', toggleRoleFields);
    </script>
</body>
</html>