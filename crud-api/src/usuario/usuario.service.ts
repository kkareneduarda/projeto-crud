import { Injectable, Inject } from '@nestjs/common';
import { Repository } from 'typeorm';
import { Usuario } from './usuario.entity';

@Injectable()
export class UsuarioService {
  constructor(
    @Inject('USUARIO_REPOSITORY')
    private usuarioRepository: Repository<Usuario>,
  ) {}

  async listar(): Promise<Usuario[]> {
    return this.usuarioRepository.find();
  }

  async buscarPorId(id: number): Promise<Usuario | null> {
    return this.usuarioRepository.findOne({ where: { id } });
  }

  async cadastrar(dados: any): Promise<Usuario[]> {
    const usuario = this.usuarioRepository.create(dados);
    return this.usuarioRepository.save(usuario);
  }

  async atualizar(id: number, dados: any): Promise<any> {
    await this.usuarioRepository.update(id, dados);
    return { mensagem: 'Atualizado com sucesso' };
  }

  async deletar(id: number): Promise<any> {
    await this.usuarioRepository.delete(id);
    return { mensagem: 'Deletado com sucesso' };
  }
}