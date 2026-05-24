<label for="nombre_proyecto">Nombre_proyecto:</label>
<input type="text" name="nombre_proyecto" id="nombre_proyecto" value="{{ old('nombre_proyecto', $gestiondeproyecto->nombre_proyecto ?? '') }}"> <br>

<label for="presupuesto">presupuesto:</label>
<input type="number" name="presupuesto" step="0.01" id="presupuesto" value="{{ old('presupuesto', $gestiondeproyecto->presupuesto ?? '') }}"> <br>


<label for="estado">estado:</label>
<select name="estado" id="estado">
    <option value="pendiente" {{ (old('estado', $gestiondeproyecto->estado ?? '') == 'pendiente') ? 'selected' : '' }}>pendiente</option>
    <option value="prosceso" {{ (old('estado', $gestiondeproyecto->estado ?? '') == 'prosceso') ? 'selected' : '' }}>prosceso</option>
    <option value="finalizado" {{ (old('estado', $gestiondeproyecto->estado ?? '') == 'finalizado') ? 'selected' : '' }}>finalizado</option>
</select> <br>

