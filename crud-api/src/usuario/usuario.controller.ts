import { Controller, Get, Post, Put, Delete, Param, Body  } from '@nestjs/common';
import { Usuario } from './usuario.entity';
import { UsuarioService } from './usuario.service';


@Controller('usuario')
export class UsuarioController {
  constructor(private readonly usuarioService: UsuarioService) {}

  @Get('/listar')
  async listar(): Promise<Usuario[]> {
        return this.usuarioService.listar();
    }

  @Get(':id')
    async buscarPorId(@Param('id') id: number): Promise<Usuario | null> {
        return this.usuarioService.buscarPorId(id);
    }

  @Post('/cadastrar')
    async cadastrar(@Body() dados: any): Promise<Usuario[]> {
        return this.usuarioService.cadastrar(dados);
    }

   @Put('/atualizar/:id')
    async atualizar(@Param('id') id: number, @Body() dados: any): Promise<any> {
        return this.usuarioService.atualizar(id, dados);
    }

   @Delete('/deletar/:id')
    async deletar(@Param('id') id: number): Promise<any> {
        return this.usuarioService.deletar(id);
    }
     
}