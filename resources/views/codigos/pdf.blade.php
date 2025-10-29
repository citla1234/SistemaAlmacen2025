<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
body { font-family: DejaVu Sans, sans-serif; text-align: center; }
.table { width: 100%; border-collapse: collapse; margin-top: 20px; }
td { width: 25%; padding: 10px; border: 1px solid #ccc; text-align: center; vertical-align: middle; }
img { width: 100px; height: 100px; }
h3 { text-align: center; color: #073673; margin-bottom: 20px; }
</style>
</head>
<body>
  <h3>Etiquetas QR - OME Almacén</h3>
  <table class="table">
    <tr>
      @foreach($codigos as $index => $c)
        <td>
          <img src="{{ public_path($c['ruta']) }}" alt="QR">
          <p><strong>{{ $c['catalogo'] }}</strong><br>Código: {{ $c['codigo'] }}</p>
        </td>
        @if(($index + 1) % 4 == 0)
          </tr><tr>
        @endif
      @endforeach
    </tr>
  </table>
</body>
</html>
