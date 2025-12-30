<?php

namespace App\Services;

use App\Models\Tenant;
use Illuminate\Support\Facades\DB;



class TenantService
{
    public function getAll(){
        $response = Tenant::all();
        return $response;
    }
    public function getById(int $id){
        $response = Tenant::find($id);
        return $response;
    }
    public function create(array $data){
        try{
            DB::beginTransaction();
            $tenant = Tenant::create($data);
            if(!$tenant){
                throw new \Exception("Error Processing Request", 1);
            }
            $response = $this->getById($tenant->id);
            DB::commit();
            return $response;
        }catch(\Exception $e){
            DB::rollBack();
            throw new \Exception("Error Processing Request", 1);
        }

    }
    public function update(int $id, array $data){
        try{

            DB::beginTransaction();
            $tenant = Tenant::find($id);

            if(!$tenant){
                throw new \Exception("Tenant not found", 1);
            }
            $tenant->update($data);
            $response = $this->getById($tenant->id);
            DB::commit();
            return $response;
        }catch(\Exception $e){
            DB::rollBack();
            throw new \Exception("Error Processing Request", 1);
        }
    }
    public function delete(int $id){
        try{
            DB::beginTransaction();
            $tenant = Tenant::find($id);
            if(!$tenant){
                throw new \Exception("Tenant not found", 1);
            }
            $tenant->delete();
            DB::commit();
            return true;
        }catch(\Exception $e){
            DB::rollBack();
            throw new \Exception("Error Processing Request", 1);
        }
    }
}
